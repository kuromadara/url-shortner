# URL Shortener Application

A Laravel-based URL shortener application with role-based access control (RBAC) and company management.

## Features

- User authentication and authorization
- Role-based access control (SuperAdmin, Admin, Member)
- Company management
- URL shortening and tracking
- Click analytics
- Clean and responsive UI

## Prerequisites

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (for frontend assets)

## Installation

1. Clone the repository
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Install NPM dependencies:
   ```bash
   npm install
   npm run build
   ```
4. Copy `.env.example` to `.env` and configure your database:
   ```bash
   cp .env.example .env
   ```
5. Generate application key:
   ```bash
   php artisan key:generate
   ```
6. Run migrations and seed the database:
   ```bash
   php artisan migrate --seed
   ```
7. Start the development server:
   ```bash
   php artisan serve
   ```

## Default Login Credentials

### SuperAdmin
- **Email:** daya.sa@sadmin.com
- **Password:** 12345678

### Admin Users
1. **Email:** admin1@admin.com
   **Password:** 12345678

2. **Email:** admin2@admin.com
   **Password:** 12345678

### Member Users
1. **Email:** member1@member.com
   **Password:** 12345678

2. **Email:** member2@member.com
   **Password:** 12345678

3. **Email:** member3@member.com
   **Password:** 12345678

## Features by Role

### SuperAdmin
- View all users across all companies
- Create new admin users
- Access all features

### Admin
- View and manage users within their company
- Create and manage short URLs
- View analytics for their company's URLs

### Member
- Create and manage their own short URLs
- View their own URL analytics
