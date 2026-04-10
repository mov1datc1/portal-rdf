INSERT INTO course_levels (id, code, name, description, created_at, updated_at) VALUES
(1,'A1','A1 - Introductorio','Bases del francés para principiantes',NOW(),NOW()),
(2,'A2','A2 - Básico','Consolidación de estructuras básicas',NOW(),NOW()),
(3,'B1','B1 - Intermedio','Comunicación fluida en contextos cotidianos',NOW(),NOW()),
(4,'B2','B2 - Intermedio Alto','Mayor precisión oral y escrita',NOW(),NOW());

INSERT INTO student_groups (id, level_id, name, schedule_label, mode, created_at, updated_at) VALUES
(1,3,'B1 Conversación Nocturno','Lun/Mié 19:00','online',NOW(),NOW()),
(2,2,'A2 Intensivo Mañana','Mar/Jue 09:00','online',NOW(),NOW());

INSERT INTO users (id, name, email, password_hash, role, status, created_at, updated_at) VALUES
(1,'Andrea Martínez','andrea@demo.com','$2y$12$4JgFDefP40orPtcTBTC2y.rr4B9aWSgzgFJXMuKF84j3qrR00l6hS','student','active',NOW(),NOW());

INSERT INTO students (id, user_id, level_id, group_id, phone, avatar, enrollment_date, created_at, updated_at) VALUES
(1,1,3,1,'+52 55 1234 5678','https://i.pravatar.cc/160?img=32','2025-10-12',NOW(),NOW());

INSERT INTO teachers (id, name, email, specialty, bio, created_at, updated_at) VALUES
(1,'Claire Dubois','claire@lesroisdufrancais.com','Conversación B1-B2','Especialista en pronunciación y fluidez.',NOW(),NOW()),
(2,'Julien Martin','julien@lesroisdufrancais.com','Gramática y preparación DELF','10 años preparando exámenes oficiales.',NOW(),NOW()),
(3,'Camille Laurent','camille@lesroisdufrancais.com','Comprensión auditiva','Experta en metodología inmersiva.',NOW(),NOW());

INSERT INTO class_sessions (id, group_id, teacher_id, title, session_type, start_at, end_at, meeting_url, recording_url, notes, created_at, updated_at) VALUES
(1,1,1,'Conversation: Vie quotidienne','live','2026-04-12 19:00:00','2026-04-12 20:30:00','https://zoom.us/j/100000001',NULL,'Enfoque en espontaneidad oral',NOW(),NOW()),
(2,1,2,'Grammaire: Subjonctif','live','2026-04-14 19:00:00','2026-04-14 20:30:00','https://zoom.us/j/100000002',NULL,'Casos frecuentes del subjonctif',NOW(),NOW()),
(3,1,3,'Écoute active: Podcast','hybrid','2026-04-16 19:00:00','2026-04-16 20:30:00','https://zoom.us/j/100000003','https://video.example.com/rec/3','Comprensión de acentos',NOW(),NOW()),
(4,1,1,'Atelier: Débats guidés','live','2026-04-19 19:00:00','2026-04-19 20:30:00','https://zoom.us/j/100000004',NULL,'Estructuras de opinión',NOW(),NOW()),
(5,1,2,'Vocabulaire: Travail & carrière','recorded','2026-04-21 19:00:00','2026-04-21 20:30:00',NULL,'https://video.example.com/rec/5','Clase grabada de refuerzo',NOW(),NOW()),
(6,1,3,'Prononciation: Sons nasales','live','2026-04-23 19:00:00','2026-04-23 20:30:00','https://zoom.us/j/100000006',NULL,'Corrección fonética individual',NOW(),NOW()),
(7,1,1,'Simulation DELF B1','hybrid','2026-04-26 19:00:00','2026-04-26 20:30:00','https://zoom.us/j/100000007','https://video.example.com/rec/7','Práctica integral',NOW(),NOW()),
(8,1,2,'Culture française: Médias','live','2026-04-28 19:00:00','2026-04-28 20:30:00','https://zoom.us/j/100000008',NULL,'Análisis de actualidad',NOW(),NOW());

INSERT INTO resources (id, level_id, title, resource_type, category, description, thumbnail_url, resource_url, created_at, updated_at) VALUES
(1,3,'Guide B1 - Connecteurs logiques','pdf','Gramática','PDF para unir ideas con naturalidad',NULL,'https://files.example.com/guide-b1-connecteurs.pdf',NOW(),NOW()),
(2,3,'Vidéo: Présenter son opinion','video','Conversación','Video práctico con ejemplos',NULL,'https://files.example.com/video-opinion-b1',NOW(),NOW()),
(3,3,'Audio: Compréhension niveau B1','audio','Listening','Ejercicio auditivo con preguntas',NULL,'https://files.example.com/audio-b1-01.mp3',NOW(),NOW()),
(4,3,'Fiche: Expressions idiomatiques','pdf','Vocabulario','Expresiones comunes en Francia',NULL,'https://files.example.com/fiche-idiomatiques.pdf',NOW(),NOW()),
(5,3,'Playlist: Prononciation','link','Pronunciación','Colección de recursos externos',NULL,'https://youtube.com/playlist?list=demo-b1',NOW(),NOW()),
(6,3,'Atelier écrit: Lettre formelle','pdf','Writing','Plantillas para escritura formal',NULL,'https://files.example.com/lettre-formelle.pdf',NOW(),NOW()),
(7,3,'Vidéo: DELF B1 stratégie','video','Examen','Cómo responder mejor en DELF B1',NULL,'https://files.example.com/delf-b1-strategy',NOW(),NOW()),
(8,3,'Audio: Dialogue professionnel','audio','Listening','Simulación de entrevista laboral',NULL,'https://files.example.com/audio-dialogue.mp3',NOW(),NOW());

INSERT INTO student_attendance (student_id, class_session_id, status, registered_at, created_at, updated_at) VALUES
(1,1,'present','2026-04-12 20:35:00',NOW(),NOW()),
(1,2,'late','2026-04-14 19:18:00',NOW(),NOW()),
(1,3,'present','2026-04-16 20:31:00',NOW(),NOW()),
(1,4,'present','2026-04-19 20:32:00',NOW(),NOW()),
(1,5,'present','2026-04-21 20:29:00',NOW(),NOW()),
(1,6,'justified','2026-04-23 19:00:00',NOW(),NOW());

INSERT INTO student_resource_progress (student_id, resource_id, progress_percent, completed_at, created_at, updated_at) VALUES
(1,1,100,'2026-04-02 12:00:00',NOW(),NOW()),
(1,2,80,NULL,NOW(),NOW()),
(1,3,100,'2026-04-04 18:20:00',NOW(),NOW()),
(1,4,60,NULL,NOW(),NOW()),
(1,5,100,'2026-04-07 21:10:00',NOW(),NOW()),
(1,6,30,NULL,NOW(),NOW()),
(1,7,95,NULL,NOW(),NOW()),
(1,8,70,NULL,NOW(),NOW());

INSERT INTO evaluations (id, level_id, title, evaluation_type, total_score, due_date, created_at, updated_at) VALUES
(1,3,'Quiz Grammaire Unité 5','quiz',100,'2026-04-18',NOW(),NOW()),
(2,3,'Expression Orale - Simulation','oral',100,'2026-04-25',NOW(),NOW()),
(3,3,'Production Écrite B1','writing',100,'2026-04-30',NOW(),NOW());

INSERT INTO student_evaluation_results (student_id, evaluation_id, score, status, feedback, completed_at, created_at, updated_at) VALUES
(1,1,86,'completed','Buen manejo gramatical, revisar conectores.', '2026-04-18 20:00:00',NOW(),NOW()),
(1,2,NULL,'pending','Programada para la próxima semana.', NULL,NOW(),NOW()),
(1,3,91,'completed','Excelente estructura y vocabulario.', '2026-04-08 19:40:00',NOW(),NOW());

INSERT INTO calendar_events (student_id, class_session_id, title, event_type, start_at, end_at, details, created_at, updated_at) VALUES
(1,1,'Clase en vivo: Conversation','class','2026-04-12 19:00:00','2026-04-12 20:30:00','Sesión grupal por Zoom',NOW(),NOW()),
(1,2,'Clase en vivo: Subjonctif','class','2026-04-14 19:00:00','2026-04-14 20:30:00','Repaso y práctica guiada',NOW(),NOW()),
(1,NULL,'Entregar writing task','task','2026-04-17 22:00:00','2026-04-17 22:30:00','Subir PDF al portal',NOW(),NOW()),
(1,NULL,'Quiz Grammaire','exam','2026-04-18 19:00:00','2026-04-18 20:00:00','Evaluación online',NOW(),NOW()),
(1,NULL,'Recordatorio: práctica oral','reminder','2026-04-20 18:00:00','2026-04-20 18:30:00','15 minutos de conversación',NOW(),NOW()),
(1,6,'Clase: Sons nasales','class','2026-04-23 19:00:00','2026-04-23 20:30:00','Práctica intensiva de pronunciación',NOW(),NOW());
