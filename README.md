# Rifa UPLA - Migración a Laravel MVC y API REST con JWT (Certamen 2)
Asignatura: Desarrollo Web / Servicios Web Institución: Universidad de Playa Ancha (UPLA) Integrantes: Matias Vallejos Enlace del Video de Demostración:
https://drive.google.com/drive/folders/1fbHGWcrteASggQMuhtLo_Zeu9CMlm27i?usp=drive_link

Aplicación web y API REST desarrollada en Laravel 12 con arquitectura Modelo-Vista-Controlador (MVC), autenticación web nativa y seguridad API basada en JSON Web Tokens (php-open-source-saver/jwt-auth).

## Instalación y Ejecución Local

1. Instalar dependencias: composer install
2. Configurar entorno y claves: cp .env.example .env && php artisan key:generate && php artisan jwt:secret
3. Migrar y poblar base de datos: php artisan migrate --seed --seeder=RifaSeeder
4. Enlazar almacenamiento: php artisan storage:link
5. Iniciar servidor: php artisan serve

## Credenciales de Prueba

- Plataforma Web (http://127.0.0.1:8000): Usuario userupla | Contraseña upla123
- API REST JWT (http://127.0.0.1:8000/api/login): Usuario admin | Contraseña 1234
