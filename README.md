# BigFox Project Tracking & Expense Control System

Laravel 13 application for project tracking, daily updates, expense control, dashboard reporting, audit trail, queues, and Windows-first deployment.

## Requirements

- PHP 8.3+
- Composer 2+
- MySQL 8+ or MariaDB 10.11+
- Node.js 20+
- Windows/XAMPP for local use or IIS/Apache/Nginx for production

## Local Setup

```powershell
copy .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Demo logins:

- admin@bigfox.test / password
- pm@bigfox.test / password

## Validation

```powershell
php artisan migrate:fresh --seed
php artisan test
npm run build
```

## Windows Scheduler

Run `scripts/windows/install-scheduler-task.ps1` as Administrator after updating paths.

## Queue Worker

Run `scripts/windows/queue-worker.ps1` for a foreground worker, or register it as a Windows service with NSSM.
