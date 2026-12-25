# Placement Job Portal

Job and application tracker built with Laravel, Vue 3, Inertia, Tailwind CSS and MySQL.

## Version matrix
| Tool     | Version |
|----------|---------|
| PHP      | 8.5.14  |
| Laravel  | 13.49.0 |
| Composer | 2.11.4  |
| Node.js  | 24.12.0 |
| npm      | 11.6.2  |
| MySQL    | 8.4.13  |

## Prerequisites
Laravel Herd (or PHP and Composer), Node.js, MySQL and Git.

## Setup (Windows PowerShell)
```
git clone https://github.com/rehmanjaweria90-hub/placement-job-portal.git
cd placement-job-portal
composer install
npm install
copy .env.example .env
php artisan key:generate
```
Set DB_PASSWORD in .env, then run:
```
php artisan migrate --seed
npm run build
php artisan serve
```
Open http://127.0.0.1:8000

## Data policy
Only synthetic sample data is used. Never commit real passwords or private data.
