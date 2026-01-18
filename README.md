<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# ⭐ My Wishlist App

A simple and elegant wishlist application built with Laravel 12. Perfect for learning CRUD concepts and Laravel fundamentals.

## ✨ Features

- Add new wishlist items
- Edit existing wishlists
- Delete wishlists
- Filter by urgency level
- Clean CRUD implementation

> **Note:** Authentication is not implemented yet.

## 🛠 Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Blade Templates

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- PHP 8.2 or newer
- Composer
- MySQL
- Node.js & NPM (optional)

## 🚀 Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/teguhsuryaro/my-wishlist-with-laravel12.git
cd my-wishlist-with-laravel12
```

### 2. Install dependencies

```bash
composer install
```

### 3. Set up environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the server

```bash
php artisan serve
```

Visit `http://localhost:8000` to see the application.

## 🎯 Learning Goals

This project was built to:

- Understand Laravel 12 fundamentals
- Practice MVC architecture
- Master CRUD operations
- Build a portfolio-worthy project

## 📝 Future Improvements

- [ ] Add user authentication
- [ ] Implement categories
- [ ] Add image uploads
- [ ] Create API endpoints

## 👨‍💻 Author

**Surya (Teguh Surya)**

- GitHub: [@teguhsuryaro](https://github.com/teguhsuryaro)

---

⭐ If you find this project helpful, please consider giving it a star!
