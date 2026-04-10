# Portal de Alumnos - Les Rois Du Français

Proyecto base en **PHP 8 + MySQL + Bootstrap 5 + JavaScript vanilla** con arquitectura MVC ligera, listo para hosting compartido con Apache (Hostinger o similar).

## Estructura

- `public/`: punto de entrada y assets
- `app/config`: configuración y conexión PDO
- `app/core`: utilidades, sesión, auth, base MVC
- `app/controllers`: controladores por módulo
- `app/models`: acceso a datos
- `app/views`: layouts, parciales y vistas
- `database/schema.sql`: esquema completo
- `database/seed.sql`: datos demo de academia
- `storage/logs`: carpeta para logs

## Instalación

1. Crear base de datos MySQL (ej. `portal_rdf`).
2. Importar SQL:
   - `database/schema.sql`
   - `database/seed.sql`
3. Editar credenciales en `app/config/config.php`.
4. Publicar el repo en el hosting y apuntar el dominio/subdominio a `public/`.
5. Abrir `login.php`.

## Acceso demo

- Email: `andrea@demo.com`
- Password: `Demo1234*`

> En base de datos solo se guarda hash (`password_hash`), nunca contraseña plana.

## Módulos implementados

- Login / logout
- Recuperación de contraseña (token básico para entorno demo)
- Dashboard
- Mis clases
- Recursos
- Progreso
- Estadísticas
- Calendario
- Perfil (cambio de contraseña)
- Sidebar colapsable + chatbot UI flotante placeholder

## Seguridad incluida

- `password_hash()` y `password_verify()`
- sesiones PHP con regeneración de ID
- protección CSRF en formularios sensibles
- validación básica de inputs
- PDO con prepared statements

