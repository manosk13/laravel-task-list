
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
