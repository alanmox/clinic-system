# ClinicCare — Patient Appointment Management System

A clinic appointment management system built with vanilla PHP 8+, MySQL, and AES-256-CBC encryption for sensitive patient data.

## Features

- Patient registration and authentication
- Book, view, and cancel appointments
- Admin dashboard with CRUD for doctors and appointments
- AES-256-CBC encryption for PII (patient name, phone, address, appointment reason)
- Monthly and per-doctor analytics reports
- Responsive CSS design system

## Requirements

- PHP 8.1+
- MySQL 8.0+ / MariaDB 10.5+
- Composer
- PDO MySQL extension (`php-pdo-mysql`)

## Quick Start (local)

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
# Edit .env with your database credentials and a strong ENCRYPTION_KEY (32 chars)

# 3. Create the database
mysql -u root -p < database/schema.sql

# 4. Start the dev server
php -S localhost:8000
```

Open http://localhost:8000 and log in with:

| Role    | Username | Password  |
|---------|----------|-----------|
| Admin   | `admin`  | `admin123`|

**Change the admin password immediately after first login.**

## Docker Deployment

```bash
# Generate a strong encryption key
export ENCRYPTION_KEY=$(openssl rand -hex 16)

# Start services
docker compose up -d --build

# Wait for MySQL to initialize, then visit:
# http://localhost:8080
```

## Environment Variables

| Variable          | Default                         | Description                              |
|-------------------|---------------------------------|------------------------------------------|
| `APP_NAME`        | `ClinicCare`                    | Application display name                 |
| `APP_ENV`         | `production`                    | `production` or `development`            |
| `APP_DEBUG`       | `false`                         | Show errors when `true`                  |
| `APP_URL`         | _(auto-detected)_               | Override the base URL                    |
| `DB_HOST`         | `127.0.0.1`                     | MySQL host                                |
| `DB_PORT`         | `3306`                          | MySQL port                                |
| `DB_NAME`         | `clinic_db`                     | Database name                             |
| `DB_USER`         | `root`                          | Database user                             |
| `DB_PASS`         | _(empty)_                       | Database password                         |
| `DB_CHARSET`      | `utf8mb4`                       | Connection charset                        |
| `ENCRYPTION_KEY`  | —                               | **Required.** AES-256-CBC key (32 chars)  |
| `SESSION_TIMEOUT` | `1800`                          | Session lifetime in seconds               |

## Security

- Passwords hashed with `password_hash()` (bcrypt)
- All queries use PDO prepared statements (SQL injection prevention)
- PII encrypted with AES-256-CBC via OpenSSL
- Session cookies: `HttpOnly`, `SameSite=Lax`, `secure` flag on HTTPS
- `.env` file excluded from version control
- Custom error handler logs without exposing details in production

## Project Structure

```
├── assets/css/style.css     # Design system (CSS variables, responsive)
├── classes/                 # OOP classes (Person, Patient, Admin, Doctor, etc.)
├── config/config.php        # Bootstrap: env loading, session, error handler
├── database/schema.sql      # Database schema + seed data
├── pages/
│   ├── admin/               # Admin dashboard, doctors, appointments, patients, reports
│   ├── patient/             # Patient dashboard, booking, history, profile
│   ├── partials/            # Navbar partials
│   ├── register.php         # Patient self-registration
│   └── logout.php           # Session destroy
├── index.php                # Login page / entry point
├── Dockerfile               # PHP-Apache container
└── docker-compose.yml       # App + MySQL orchestration
```
