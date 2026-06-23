
> [!WARNING]
> **Educational Project**
>
> This repository was created as part of the course **Master Laravel, PHP & Full-Stack Skills by Building 5 Production-Ready Apps!** by Piotr Jura, available on Udemy.
>
> The purpose of this project is to deepen knowledge of **Laravel**, **PHP**, and **full-stack application development** through practical, hands-on experience. It is intended solely for educational and learning purposes.
>
> **Course:** https://www.udemy.com/course/laravel-beginner-fundamentals/
>
> **All credits for the course content and instruction belong to Piotr Jura.**
# 📝 Task Management App (Laravel 11)

A clean, modular Task Management web application built to demonstrate modern MVC design patterns, strict backend validation, and elegant state management within the **Laravel 11** ecosystem.

---

## 🛠️ Technical Stack & Architecture
* **Backend Framework:** Laravel 11 (PHP 8.2+)
* **Architecture Pattern:** Model-View-Controller (MVC)
* **Template Engine:** Blade Components
* **Database & ORM:** MySQL & Eloquent ORM
* **Styling:** CSS3 & Responsive Layout Layouts

---

## 💎 Core Engineering Features Implemented

### 1. Robust CRUD Operations & State Routing
* Complete implementation of Task Creation, Reading, Updating, and Deletion using resource-driven controllers.
* Integrated toggle handling for dynamic task status switching (Completed / Incomplete).

### 2. Strict Server-Side Validation
* Safe request data mapping using built-in Laravel validator engine.
* Prevents malformed inputs, handling `required`, `max:255`, and strict string type constraints to guarantee database integrity.

### 3. Eloquent Datamapping & Migrations
* Declarative database schema version control through strict Laravel migrations.
* Optimized database interaction leveraging Eloquent models, avoiding loose SQL injections.

### 4. Interactive Blade UI Layouts
* Reusable components using `@extends`, `@section`, and conditional rendering `@if` directive structures.
* Modern status badge notifications alerting the user for validation errors or successful operations.

---

## 🔍 Code Quality & Best Practices Disclaimer
> 💡 **Developer's Note:** While this repository represents a foundational task-application built as part of my deep-dive into Laravel 11, the entire codebase has been reviewed and structured applying my **3.5+ years of commercial web development experience**. 
> 
> Unlike typical beginner tutorials, attention was given to routing security, separation of concerns (keeping views clean of database logic), code readability, and standard OOP principles.

---

## ⚙️ Local Installation Guide

Follow these steps to run this project locally:

1. Clone the repository:
   ```bash
   git clone https://github.com
   cd laravel-task-list
   ```

2. Install backend dependencies via Composer:
   ```bash
   composer install
   ```

3. Configure environment variables:
   ```bash
   cp .env.example .env
   ```
   *Open `.env` and configure your local MySQL database settings.*

4. Generate application encryption key:
   ```bash
   php artisan key:generate
   ```

5. Run database migrations:
   ```bash
   php artisan migrate
   ```

6. Boot up the local development server:
   ```bash
   php artisan serve
   ```
   *The application will be live at `http://127.0.0.1:8000`*
