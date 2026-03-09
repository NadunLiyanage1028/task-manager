# Task Management REST API & Frontend

Task Manager web application built for Agro Ventures Digital Software Engineering Intern technical assessment (Track A – Laravel + MySQL).

## Features Implemented

- User authentication (register, login, logout) using Laravel Sanctum + API tokens
- Full Task CRUD (create, read, update, delete) with **soft deletes**
- Task ownership — users can only manage their own tasks
- Filtering by status (pending, in_progress, completed)
- Search by title or description
- Pagination (5 tasks per page on full list, recent tasks preview on dashboard)
- Modern browser-based frontend (HTML + Tailwind CSS + vanilla JS)
- Dashboard: add tasks + recent tasks preview (paginated)
- Full tasks page: search, filter, edit/delete with confirmation dialogs
- Profile management: edit name/email/password + delete account
- Success/error popups for better UX

## Tech Stack

- Backend: Laravel 12 + MySQL + Sanctum (API authentication)
- Frontend: HTML + Tailwind CSS (CDN) + vanilla JavaScript (fetch API)
- Database: MySQL

## Setup Instructions

1. **Clone the repository**
 
git clone https://github.com/NadunLiyanage1028/task-manager.git

2. **Install dependenciesBashcomposer install**
composer install

3. **Copy .env.example to  env**
cp .env.example .env

4. **Generate app keyBashphp artisan key:generate**
Configure database in .envCreate a MySQL database named task_manager . 
Update .env with your MySQL credentials (blank root password is fine for local setup).

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=

6. **Run migrations**
php artisan migrate

7. **Start the server**

php artisan serve

Open in browserGo to: http://127.0.0.1:8000/login.html

Register a new account
Login → access dashboard


8. **Project Structure Highlights**

routes/api.php: API routes (public auth + protected tasks/profile)
app/Http/Controllers/Api/: Controllers for Auth, Tasks, User
public/: Static frontend pages (login.html, register.html, index.html dashboard, tasks.html full list)
.env.example: Sample environment configuration

9. **Assumptions & Notes**

MySQL with blank root password (common on local setup)
No email verification or password reset (kept simple per assessment scope)
Soft deletes used for tasks (not users)
Frontend uses localStorage for token (simple, no refresh token)
Tailwind via CDN (no build step needed)
Pagination limit: 5 per page on full list (recent preview on dashboard also 5)

7. **Demo Video**

[https://drive.google.com/drive/folders/1w_OndyZ_59pqOyvDuJRNJ6tD4b98CXQo]

Author
Nadun Liyanage
Software Engineering Intern Applicant


   