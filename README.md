# Minibiblioteca (Fase 1)

Aplicación Laravel para gestionar autores y libros.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

## Base de datos

Como administrador de MySQL, crea la base y el usuario de la aplicación:

```sql
CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'biblioteca'@'localhost' IDENTIFIED BY 'CAMBIA_ESTA_CLAVE';
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca'@'localhost';
FLUSH PRIVILEGES;
```

Configura en `.env` la conexión MySQL usando esa misma contraseña y ejecuta las migraciones:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=biblioteca
DB_PASSWORD=CAMBIA_ESTA_CLAVE

APP_LOCALE=es
APP_FALLBACK_LOCALE=es

ADMIN_NAME="Administrador"
ADMIN_EMAIL=admin@biblioteca.local
ADMIN_PASSWORD=CAMBIA_ESTA_CLAVE
```

```bash
php artisan migrate --seed
```

## Administrador de pruebas

- Email: `admin@biblioteca.local`
- Contraseña: el valor de `ADMIN_PASSWORD` en `.env`
