CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS course_levels (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code ENUM('A1','A2','B1','B2','C1','C2') NOT NULL UNIQUE,
    name VARCHAR(80) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS student_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    level_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    schedule_label VARCHAR(80) NOT NULL,
    mode ENUM('online','presencial','mixto') NOT NULL DEFAULT 'online',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_group_level (level_id),
    CONSTRAINT fk_group_level FOREIGN KEY (level_id) REFERENCES course_levels(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    level_id INT UNSIGNED NOT NULL,
    group_id INT UNSIGNED NOT NULL,
    phone VARCHAR(30) NULL,
    avatar VARCHAR(255) NULL,
    enrollment_date DATE NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_students_level (level_id),
    INDEX idx_students_group (group_id),
    CONSTRAINT fk_students_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_students_level FOREIGN KEY (level_id) REFERENCES course_levels(id),
    CONSTRAINT fk_students_group FOREIGN KEY (group_id) REFERENCES student_groups(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS teachers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    specialty VARCHAR(120) NOT NULL,
    bio TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS class_sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_id INT UNSIGNED NOT NULL,
    teacher_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    session_type ENUM('live','recorded','hybrid') NOT NULL DEFAULT 'live',
    start_at DATETIME NOT NULL,
    end_at DATETIME NOT NULL,
    meeting_url VARCHAR(255) NULL,
    recording_url VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_class_group (group_id),
    INDEX idx_class_teacher (teacher_id),
    INDEX idx_class_start (start_at),
    CONSTRAINT fk_class_group FOREIGN KEY (group_id) REFERENCES student_groups(id),
    CONSTRAINT fk_class_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS resources (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    level_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    resource_type ENUM('pdf','video','audio','link') NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NULL,
    thumbnail_url VARCHAR(255) NULL,
    resource_url VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_resources_level (level_id),
    INDEX idx_resources_type (resource_type),
    CONSTRAINT fk_resources_level FOREIGN KEY (level_id) REFERENCES course_levels(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS student_attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    class_session_id INT UNSIGNED NOT NULL,
    status ENUM('present','absent','late','justified') NOT NULL DEFAULT 'present',
    registered_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_attendance (student_id, class_session_id),
    INDEX idx_attendance_status (status),
    CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES students(id),
    CONSTRAINT fk_att_class FOREIGN KEY (class_session_id) REFERENCES class_sessions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS student_resource_progress (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    resource_id INT UNSIGNED NOT NULL,
    progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
    completed_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_resource_progress (student_id, resource_id),
    CONSTRAINT fk_sr_student FOREIGN KEY (student_id) REFERENCES students(id),
    CONSTRAINT fk_sr_resource FOREIGN KEY (resource_id) REFERENCES resources(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS evaluations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    level_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    evaluation_type ENUM('quiz','oral','writing','mock_exam') NOT NULL,
    total_score DECIMAL(5,2) NOT NULL DEFAULT 100,
    due_date DATE NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_eval_level (level_id),
    CONSTRAINT fk_eval_level FOREIGN KEY (level_id) REFERENCES course_levels(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS student_evaluation_results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    evaluation_id INT UNSIGNED NOT NULL,
    score DECIMAL(5,2) NULL,
    status ENUM('pending','completed') NOT NULL DEFAULT 'pending',
    feedback TEXT NULL,
    completed_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uniq_student_eval (student_id, evaluation_id),
    CONSTRAINT fk_ser_student FOREIGN KEY (student_id) REFERENCES students(id),
    CONSTRAINT fk_ser_eval FOREIGN KEY (evaluation_id) REFERENCES evaluations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS calendar_events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    class_session_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    event_type ENUM('class','task','exam','reminder') NOT NULL,
    start_at DATETIME NOT NULL,
    end_at DATETIME NULL,
    details TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_calendar_student (student_id),
    INDEX idx_calendar_start (start_at),
    CONSTRAINT fk_cal_student FOREIGN KEY (student_id) REFERENCES students(id),
    CONSTRAINT fk_cal_class FOREIGN KEY (class_session_id) REFERENCES class_sessions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_pr_user (user_id),
    INDEX idx_pr_expires (expires_at),
    CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
