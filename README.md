# ShortURL Project

A simple and powerful URL shortening service built with Laravel 11. This project features role-based access for SuperAdmins, Admins, and Members, and includes a built-in analytics system to track link performance.

---

### Technical Documentation
For a deep dive into the system architecture and implementation details, please see the **[TECHNICAL_OVERVIEW.md](TECHNICAL_OVERVIEW.md)** file.

---

## Installation Guide

Follow these simple steps to get the project running on your local machine:

1. **Install Dependencies**
   Run this command in your terminal:
   ```bash
   composer install
   ```

2. **Setup Environment**
   Create your environment file and generate a security key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**
   Create the database and add the initial admin account:
   ```bash
   php artisan migrate:fresh --seed
   ```

**Login Credentials:**
- **Email:** superadmin@example.com
- **Password:** password

---

## How to Run

To start the project, run:
```bash
php artisan serve
```
Then visit `http://localhost:8000` in your browser.

---

## AI Attribution
The Database Schema, Eloquent Models, and some Blade design files were created using the AI tool Antigravity.