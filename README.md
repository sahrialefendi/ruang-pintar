
# 🎓 Ruang Pintar - E-Learning Management System

Ruang Pintar is a web-based learning management system designed to support digital learning activities between administrators, lecturers, and students.

The application provides a centralized platform for managing courses, learning materials, assignments, and student learning activities.

## ✨ Features

- Role-based authentication:
  - Admin
  - Dosen (Lecturer)
  - Mahasiswa (Student)
- Course management
- Lecturer and student management
- Course registration management
- Learning material management
- Assignment creation and management
- Student assignment activities
- Learning dashboard

## 🛠️ Technologies

- PHP
- Laravel
- MySQL
- Bootstrap 5
- HTML
- CSS
- JavaScript

## 📸 Screenshots

Add screenshots of the application here.

Suggested screenshots:

- Landing Page
- Login Page
- Admin Dashboard
- Lecturer Dashboard
- Student Dashboard
- Course Management
- Assignment Management

## ⚙️ Requirements

- PHP (version compatible with composer.json)
- Composer
- MySQL
- Node.js and npm (if frontend assets need to be built)
- Git

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/sahrialefendi/ruang-pintar.git
```

### 2. Enter the project directory

```bash
cd ruang-pintar
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Configure environment

Copy `.env.example` to `.env`.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure database

Create a MySQL database named `ruang_pintar`.

Configure the database credentials in the `.env` file.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Install frontend dependencies

If the project uses Vite:

```bash
npm install
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## 👨‍💻 Developer

**Sahrial Efendi**

Informatics and Computer Education Student

Software Developer | Educator

## 🎯 Project Purpose

Developed as an educational project to implement web development skills and digital learning management concepts.

## 📄 License

This project is intended for educational and portfolio purposes.
