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
