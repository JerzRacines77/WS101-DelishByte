# Delish Bytes - Foods Ordering & Management System (WS101)

An online food ordering and management platform built with **Laravel 11 / PHP 8.3+** and **MySQL**. Featuring customer ordering workflows, admin inventory and order dispatch management, dark/light themes, and security-hardened authentication.

---

## 👥 Project Information & Team Members

- **Project Name:** Delish Bytes (Foods Web Application)
- **Course / Subject:** WS101
- **Team Members:**
  - **Jerz**

---

## 🚀 Setup Instructions (Fresh XAMPP Install)

Follow these steps to set up and run the application locally on a machine with a fresh XAMPP installation:

### 1. Prerequisites
- **XAMPP** (with Apache, MySQL, and PHP 8.2 or 8.3+ enabled)
- **Composer** (PHP dependency manager)
- **Node.js & npm** (for frontend asset compilation)
- **Git** (optional, for cloning)

---

### 2. Project Placement
Place the project folder inside your workspace or inside XAMPP's `htdocs` directory:
```bash
# Example path:
C:\xampp\htdocs\foods
# or your active workspace directory
```

---

### 3. Start XAMPP Services
1. Open the **XAMPP Control Panel**.
2. Start the **Apache** service.
3. Start the **MySQL** service.

---

### 4. Create the MySQL Database
1. Open your browser and go to **phpMyAdmin**: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click **New** in the left sidebar.
3. Enter database name: `food_laravel`
4. Set collation to `utf8mb4_unicode_ci` and click **Create**.

---

### 5. Configure Environment (`.env`)
1. In the project root, copy `.env.example` to `.env` if `.env` does not already exist:
   ```bash
   cp .env.example .env
   ```
2. Verify or update the database configuration in `.env`:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=food_laravel
   DB_USERNAME=root
   DB_PASSWORD=

   # Default Admin Seeder Credentials
   ADMIN_SEED_NAME=admin
   ADMIN_SEED_PASSWORD=foods1234
   ```

---

### 6. Install Dependencies & Build Assets
Open your terminal (PowerShell, Command Prompt, or Git Bash) inside the project directory:

```bash
# 1. Install PHP dependencies
composer install

# 2. Generate application encryption key
php artisan key:generate

# 3. Install and compile frontend assets
npm install
npm run build
```

---

### 7. Run Database Migrations & Seeders
Run the database migrations to automatically build all normalized tables (with foreign keys and cascading integrity) and seed the default admin account:

```bash
php artisan migrate --seed
```

*(Note: If you have a legacy `.sql` export file, you can alternatively import it directly via phpMyAdmin's **Import** tab into `food_laravel`, then run `php artisan migrate` to ensure recent schema upgrades are applied).*

---

### 8. Run the Application
Start the local Laravel development server:
```bash
php artisan serve
```

Visit the application in your browser:
- **Customer Storefront:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Admin Portal:** [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)

---

## 🔑 Default Test Accounts & Credentials

### 🛡️ Admin Account (Administrative Dashboard)
- **Portal URL:** `http://127.0.0.1:8000/admin/login`
- **Username:** `admin`
- **Password:** `foods1234`

### 👤 Customer Account (Pre-registered Storefront User)
- **Portal URL:** `http://127.0.0.1:8000/login`
- **Email:** `j1@yahoo.com`
- **Password:** `123123123`

*(You can also register any new customer account directly on the registration page).*

---

## ✨ Features Overview

### 🛍️ Customer Experience
- **Interactive Storefront & Catalog:** Browse menu categories (*Main Dish, Side Dish, Drinks, Desserts*) with clean routing and category filters.
- **Search Engine:** Safe, bound SQL parameterized search to find food items quickly.
- **Product Quick View:** Detailed view of products with quantity selector and cart integration.
- **Last Viewed Product Cookie:** Automatic 30-day HTTP-only cookie tracking the visitor's most recently viewed product, featured on the homepage.
- **Cart & Dynamic Checkout:** Real-time quantity adjustments, cart totals, and atomic database checkout transactions.
- **Two-Column Orders Showcase:** Order history and active orders displayed with a right-hand product showcase card.
- **Order Cancellation:** Customers can cancel pending orders directly with a confirmation dialog, automatically archiving them to history.
- **Customer Support Inbox:** Real-time messaging thread between customers and the shop administration.

### 🛡️ Admin & Operational Controls
- **Comprehensive Admin Dashboard:** Real-time statistics on revenue, active orders, product inventory, and customer messages.
- **Catalog Management (CRUD):** Add, edit, and safely hide/unhide menu items (soft unlisting keeps order item history intact).
- **Secure Image Uploads:** Automatic image validation (`mimes:jpg,jpeg,png,webp`, `max:2MB`) with randomized hash filenames.
- **Order Dispatch & Archiving:** Update order status (`pending`, `delivering`, `completed`, `cancelled`) and clear fulfilled orders into read-only permanent history.
- **Customer & Admin Account Controls:** Manage registered users, view customer profiles, and create administrator credentials.

### 🔒 Security & Architecture
- **Bcrypt Password Security:** Secure password hashing across customer and administrative models, with automated SHA-1 upgrade migration.
- **Dual Authentication Guards & Middleware:** Isolated `web` and `admin` guards. Customer accounts attempting to tamper with admin routes are halted with an explicit `403 Forbidden`.
- **Session Security:** Automatic `session()->regenerate()` on login and complete `session()->invalidate()` on logout to eliminate session fixation.
- **Relational Integrity:** Foreign key constraints across `cart`, `orders`, `order_items`, and `messages` tables with cascading deletes.
- **Database Exception Handling:** `try...catch (\Illuminate\Database\QueryException $e)` wrapping database operations with error logging (`Log::error`) and user-friendly redirect messages.
- **WCAG-Compliant Dark Mode:** Client-side zero-latency theme toggle remembered via `localStorage` with dedicated high-contrast palettes for cards, confirmation dialogs, and status badges.
- **Automated Test Suite:** Feature and unit tests covering foreign key integrity, admin route authorization, cancel workflows, and custom helper functions (`php artisan test`).
