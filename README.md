# Tasks Pro

A modern team-based task management application built with Laravel.

Tasks Pro helps teams organize their work, manage tasks, collaborate with members, and track progress through a clean and responsive interface.

## Screenshots

### Landing Page

![Tasks Pro Landing Page](screenshots/landing-page.png)

### Dashboard

![Tasks Pro Dashboard](screenshots/dashboard.png)

### Team Management

![Tasks Pro Team Management](screenshots/team-management.png)

## Features

- **User Authentication** — Secure registration and login.
- **Team Management** — Create and manage teams.
- **Team Invitations** — Invite users to join teams.
- **Role Management** — Support for team owners and members.
- **Task Management** — Create, edit, delete, and organize tasks.
- **Task Assignment** — Assign tasks to team members.
- **Task Status Tracking** — Track task progress and status.
- **Task Filtering & Search** — Find tasks using search and status filters.
- **Access Control** — Role-based permissions for team and task operations.
- **Responsive UI** — Modern interface designed for desktop and mobile devices.

## Tech Stack

- **Backend:** PHP 8.3, Laravel 13
- **Database:** MySQL
- **Frontend:** Blade, Tailwind CSS 4, JavaScript
- **Build Tool:** Vite
- **Authentication:** Laravel Fortify

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js and npm
- MySQL

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/hammiidshojaee/tasks-pro.git
cd tasks-pro
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create your environment file

On macOS or Linux:

```bash
cp .env.example .env
```

On Windows Command Prompt:

```cmd
copy .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Update your database credentials in the `.env` file.

Example MySQL configuration:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tasks_pro
DB_USERNAME=root
DB_PASSWORD=
```

Make sure the MySQL database exists before continuing.

### 6. Install frontend dependencies

```bash
npm install
```

### 7. Build frontend assets

```bash
npm run build
```

### 8. Run database migrations

```bash
php artisan migrate
```

### 9. Start the development server

```bash
php artisan serve
```

The application will be available at:

http://127.0.0.1:8000

For frontend development with hot reloading, run the following command in a separate terminal:

```bash
npm run dev
```

## Email Configuration

To enable email notifications and team invitations, configure your mail settings in the `.env` file.

Example SMTP configuration:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-email@example.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Replace the example values with your actual SMTP provider credentials.

## Project Purpose

Tasks Pro was developed as a practical full-stack web application to demonstrate team collaboration, task management, authentication, authorization, and modern Laravel development practices.

## Copyright

Copyright (c) 2026 Hamid Shojaee. All Rights Reserved.

This repository is publicly available for viewing and evaluation purposes only.

Any use, copying, modification, redistribution, or commercial use requires prior written permission from the copyright holder.

GitHub: https://github.com/hammiidshojaee