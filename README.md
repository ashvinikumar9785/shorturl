# Enterprise URL Shortener

An elegant, highly scalable URL shortening service built on the Laravel 11 ecosystem. This application provides robust multi-tenant organization management, role-based access control (RBAC), and a secure invitation-based onboarding system.

---

> [!NOTE]
> **Technical Reviewers:** Please see the **[TECHNICAL_OVERVIEW.md](TECHNICAL_OVERVIEW.md)** for a deep dive into the system architecture and implementation details.

---

## 🏗 System Architecture & Features

This system is designed for high-performance link management within a multi-organization environment.

### 1. Multi-Tenant Architecture
The platform ensures strict data isolation between different organizations.
- Data is logically partitioned by **Company**.
- Users only interact with links and assets belonging to their specific organization.

### 2. Enterprise-Grade Authorization
Security is handled through a centralized Policy and Gate system.
- **SuperAdmin:** Global oversight for system-wide management and organization provisioning.
- **Admin:** Management access restricted to a single organization (User management & analytics).
- **Member:** Standard access for creating and managing personal shortened links.

### 3. Invitation-Only Onboarding
To maintain a secure and private ecosystem, the platform utilizes a token-based invitation system.
- Authorized administrators generate unique, time-sensitive tokens.
- New users join through these secure links, which automatically assigns them to the correct organization and role.

### 4. High-Performance Redirection Engine
The shortening engine is optimized for speed and reliability.
- **Collision-Proof Hash:** Uses a Base62 alphanumeric algorithm to ensure billions of unique combinations.
- **Fast Resolution:** Optimized database indexing allows for near-instant redirection from short codes to original destinations.

---

## 🚀 Setup & Installation Guide

This application utilizes SQLite out of the box for an extremely lightweight, zero-configuration local development experience.

### Prerequisites
- **PHP** 8.2 or higher
- **Composer**

### Step-by-Step Installation

1. **Install Dependencies:**
   ```bash
   composer install
   ```
2. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Database Setup & Seeding:**
   Run this single artisan command to create the database and seed the default admin account:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Initial SuperAdmin Credentials:*
   - **Email:** `superadmin@example.com`
   - **Password:** `password`

---

## 💻 How to Run the Project

1. **Start the Local Server:**
   ```bash
   php artisan serve
   ```
2. **Login:** Open your browser and navigate to `http://localhost:8000/login` using the SuperAdmin credentials provided above.
---

## 🛠 AI Attribution

Artificial Intelligence (**Antigravity**) was utilized specifically for the design and initial generation of the **Database Schema** and **Eloquent Models** featured in this project.
and some design or blade file created using AI tool