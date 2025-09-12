# 🎓 Swiftqueue School Dashboard

The **Swiftqueue School Dashboard** is a **full-stack web application** built with **React (TypeScript + Vite)** on the frontend, **PHP (Composer PSR-4 autoloader)** on the backend, and **MySQL** for persistent storage.

It provides a **simple yet professional platform** to manage school courses and demonstrates **secure authentication with protected routes**.

---

## ✨ Features

### 🔐 **User Authentication**

- **Register** new users
- **Login/Logout** with PHP **session-based authentication**
- Access to **`/courses`** is restricted — only **logged-in users** can view and manage courses

### 📚 **Course Management (CRUD)**

- ➕ **Create** new courses
- 👀 **View** all courses (with status filtering)
- ✏️ **Update** course details
- ❌ **Delete** courses

### 🔎 **Search & Filter**

- **Search** courses by name with **debounce** support
- **Filter** by course status (`active` / `inactive`)
- Combine **search + filter** for refined results

### 🛡️ **Security & Middleware**

- **Session-based access control**
- **CORS middleware** for frontend–backend integration

---

## 🛠️ Tech Stack

- **Frontend:** ⚛️ React · 📘 TypeScript · ⚡ Vite
- **Backend:** 🐘 PHP 8+ · 📦 Composer (PSR-4 autoloader)
- **Database:** 🗄️ MySQL 8+

# 🚀 Project Setup

## 📌 Prerequisites

Make sure the following are installed on your system:

- [XAMPP](https://www.apachefriends.org/) (for PHP + MySQL)
- [Node.js](https://nodejs.org/) (LTS version recommended)
- Composer (comes with PHP in XAMPP or install separately)

---

## ⚙️ Backend Setup (PHP + MySQL)

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Create a **new database** (e.g., `swiftqueue`)
3. Create a **new MySQL user** (or use `root`) and give it access to the database
4. Update your credentials in **`backend/config.php`**:
   ```php
   return [
     'DB_HOST' => 'localhost',
     'DB_NAME' => 'swiftqueue',
     'DB_USER' => 'root',     // or your new MySQL user
     'DB_PASS' => '',         // your MySQL password
   ```
5. Run the command for composer:

   ```php
        cd backend
        composer install
        composer dump-autoload
   ```

6. Run the database seeder to create tables and insert sample data:

   ```php
    php seeder.php
   ```

This will:

Create the users and courses tables

Insert 20 sample courses

Create a default admin user (admin@admin.com / admin123)

6. Start the backend server:
   ```php
   php -S localhost:8000 -t public
   ```

The backend API is now running at 👉 http://localhost:8000

💻 Frontend Setup (React + Vite + TypeScript)

1. Go into the frontend directory:

```bash
    cd frontend
    npm install
    npm run dev
```

The frontend will run at 👉 http://localhost:5173

Final Notes

Frontend → runs on localhost:5173

Backend → runs on localhost:8000

Make sure both are running for the app to work

Only logged-in users can access /courses (protected route)
