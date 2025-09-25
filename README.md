# Multi-Tenant Flat & Bill Management System

A comprehensive Laravel-based multi-tenant system for managing buildings, flats, and bills with role-based access
control.

## Features

- **Multi-Tenant Architecture**: Complete data isolation between house owners
- **Role-Based Access Control**: Admin, House Owner, and Tenant roles
- **Building Management**: Create and manage multiple buildings
- **Flat Management**: Manage flats with owner details
- **Bill Management**: Create, track, and manage bills with categories
- **Email Notifications**: Automated notifications for bill creation and payments
- **Due Management**: Track overdue bills and carry forward dues
- **Responsive UI**: tailwind-based responsive interface

## Tech Stack

- **Backend**: Laravel 12.x
- **Database**: MySQL 8.0+
- **Frontend**: Tailwind, Font Awesome
- **Email**: Laravel Mail with queue support
- **Authentication**: Laravel Breeze
- **Authorization**: Spatie Laravel Permission

## Installation

### Prerequisites

- PHP 8.1+
- Composer
- MySQL 8.0+
- Node.js & NPM

### Step 1: Clone Repository

```bash
git clone https://github.com/MdEahiaMondal/flat-management-system.git
cd flat-management-system
```

### Step 2: Install Dependencies

```bash
composer install
npm install && npm run build
```

### Step 3: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Configure your database in .env:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flat_management
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@flatmanagement.com"
MAIL_FROM_NAME="${APP_NAME}"
```
### Step 5: Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### Step 6: Storage & Permissions

```bash
php artisan storage:link
chmod -R 755 storage bootstrap/cache
```

### Step 7: Run the Application

```bash
php artisan serve
```
