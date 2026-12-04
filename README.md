# DelishBytes - Ordering and Management System (WS101)

An online food ordering and management platform built with **Laravel 11 / PHP 8.4+, MySQL, Tailwind CSS v4, and Vite**. It supports customer ordering, admin inventory and order dispatch management, dark/light themes, and security-hardened authentication.

---

## Project Information & Team Members

- **Project Name:** DelishBytes
- **Course / Subject:** WS101
- **Team Members:**
  - **Team Members:**
  - **Jerz Racines**
  - **Elijah Lopez**
  - **Gabriel Angelo Alvar**
  - **Symonn Jaemur Ang**
  - **Denver Jay A. Cabrera**
  
> **Note:** This project was built using the Laravel framework with explicit instructor approval, fulfilling all syllabus requirements using Laravel's Eloquent, Blade, and Middleware equivalents.

---

## Live Deployment

DelishBytes is live on Railway:

- **Customer URL:** [https://ws101-delishbyte-production.up.railway.app/](https://ws101-delishbyte-production.up.railway.app/)
- **Admin URL:** [https://ws101-delishbyte-production.up.railway.app/admin/login](https://ws101-delishbyte-production.up.railway.app/admin/login)

---

## Setup Instructions (Fresh XAMPP Install)

Follow these steps to set up and run the application locally on a machine with a fresh XAMPP installation:

> **Railway Deployment:** For cloud deployment, a `railpack.json` file is included to install necessary system dependencies such as `bison`, `libpng`, and `libicu` for PHP 8.4 compilation.

### 1. Prerequisites
- **XAMPP** (with Apache, MySQL, and PHP 8.4+ enabled)
- **Composer** (PHP dependency manager)
- **Node.js and npm** (required for Vite and Tailwind CSS v4 asset compilation)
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

### 6. Install Dependencies
Open your terminal (PowerShell, Command Prompt, or Git Bash) inside the project directory:

```bash
# 1. Install PHP dependencies
composer install

# 2. Generate application encryption key
php artisan key:generate

# 3. Install frontend dependencies
npm install

# Compile Tailwind CSS and Vite assets for a production build
npm run build
```

`npm run build` creates the optimized frontend assets for production. The `npm run dev` command is used for local development with hot reloading.

For local frontend development with hot reloading, use:

```bash
npm run dev
```

---

### 7. Run Database Migrations & Seeders
Run the database migrations to automatically build all normalized tables (with foreign keys and cascading integrity) and seed the default admin account:

```bash
php artisan migrate --seed
```

*(Note: If you have a legacy `.sql` export file, you can alternatively import it directly via phpMyAdmin's **Import** tab into `food_laravel`, then run `php artisan migrate` to ensure recent schema upgrades are applied).*

---

### 8. Compile and Run the Application
Compile the frontend assets first, then start the local Laravel development server:

```bash
npm install
npm run build
# Use `npm run dev` instead of `npm run build` for hot-reloaded development
php artisan serve
```

Alternatively, start only the PHP server after assets have already been compiled:

```bash
php artisan serve
```

Visit the application in your browser:
- **Customer Storefront:** [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Admin Portal:** [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)

---

## Default Test Accounts & Credentials

### Admin Account (Administrative Dashboard)
- **Portal URL:** `http://127.0.0.1:8000/admin/login`
- **Instructor/Admin Username:** `admin`
- **Password:** `foods1234`

### Customer Account
- **Login URL:** `http://127.0.0.1:8000/login`
- **Email:** `jay1@gmail.com`
- **Password:** `123123123`
*(You can also register a new customer account directly through the `/register` page).*

---

## Railway Deployment

DelishBytes is deployed to [Railway](https://railway.com/) using a **MySQL database**. Railway environment variables should include the application key, database connection details, and the admin seeder password.

The repository includes [`railpack.json`](railpack.json), which declares additional PHP build dependencies for Railpack. This configuration includes packages such as `bison`, `re2c`, `libpng-dev`, `libicu-dev`, `libzip-dev`, and `libsodium-dev`, allowing the PHP and image-processing dependencies to compile correctly during deployment.

Before deploying, ensure frontend dependencies are installed and assets are compiled:

```bash
npm install
npm run build
```

---

## Features Overview

### Customer Experience
- **Interactive Storefront & Catalog:** Browse menu categories (*Main Dish, Side Dish, Drinks, Desserts*) with clean routing and category filters.
- **Search Engine:** Safe, bound SQL parameterized search to find food items quickly.
- **Product Quick View:** Detailed view of products with quantity selector and cart integration.
- **Last Viewed Product Cookie:** Automatic 30-day HTTP-only cookie tracking the visitor's most recently viewed product, featured on the homepage.
- **Cart & Dynamic Checkout:** Real-time quantity adjustments, cart totals, and atomic database checkout transactions.
- **Two-Column Orders Showcase:** Order history and active orders displayed with a right-hand product showcase card.
- **Order Cancellation:** Customers can cancel pending orders directly with a confirmation dialog, automatically archiving them to history.
- **Unified Customer Support Inbox:** Real-time continuous chat thread between customers and the shop. Contact form submissions from logged-in users seamlessly append to their existing thread instead of creating duplicate tickets.

### Admin & Operational Controls
- **Comprehensive Admin Dashboard:** Real-time statistics on revenue, active orders, product inventory, and customer messages.
- **Catalog Management (CRUD):** Add, edit, and safely hide/unhide menu items (soft unlisting keeps order item history intact).
- **Secure Image Uploads:** Automatic image validation (`mimes:jpg,jpeg,png,webp`, `max:2MB`) with randomized hash filenames.
- **Order Dispatch & Archiving:** Update order status (`pending`, `delivering`, `completed`, `cancelled`) and clear fulfilled orders into read-only permanent history.
- **Customer & Admin Account Controls:** Manage registered users, view customer profiles, and create administrator credentials.
- **Data Integrity (Soft Deletion):** When an admin deletes a user account, the user is removed while their order history is preserved in the system for financial records, using `nullOnDelete` on the database foreign key.

### Security & Architecture
- **Bcrypt Password Security:** Secure password hashing across customer and administrative models, with automated SHA-1 upgrade migration.
- **Dual Authentication Guards & Middleware:** Isolated `web` and `admin` guards. Customer accounts attempting to tamper with admin routes are halted with an explicit `403 Forbidden`.
- **Forced HTTPS in Production:** `AppServiceProvider.php` uses `URL::forceScheme('https')` to ensure all routes and form submissions are secure when deployed to Railway.
- **Session Security:** Automatic `session()->regenerate()` on login and complete `session()->invalidate()` on logout to eliminate session fixation.
- **Relational Integrity:** Foreign key constraints across `cart`, `orders`, `order_items`, and `messages` tables with cascading deletes.
- **Database Exception Handling:** `try...catch (\Illuminate\Database\QueryException $e)` wrapping database operations with error logging (`Log::error`) and user-friendly redirect messages.
- **WCAG-Compliant Dark Mode:** Client-side zero-latency theme toggle remembered via `localStorage` with dedicated high-contrast palettes for cards, confirmation dialogs, and status badges.
- **Automated Test Suite:** Feature and unit tests covering foreign key integrity, admin route authorization, cancel workflows, and custom helper functions (`php artisan test`).

### Messaging System (Unified Threads)

Customer messages are grouped into one conversation per customer instead of separate tickets, so the admin inbox stays readable. A thread is not its own table: it is a customer's `messages` row plus its `message_replies`.

- `app/Http/Controllers/ContactController.php` handles `store`, which starts a thread or appends to the existing one.
- `app/Http/Controllers/InboxController.php` shows the customer's conversation and saves their replies.
- `app/Http/Controllers/Admin/MessageController.php` shows the admin inbox and handles replies and deletion.
- `app/Support/MessageThreads.php` groups a customer's `messages` rows and replies into one chronological conversation.
- `app/Models/Message.php` and `app/Models/MessageReply.php` are the two models.

**Message Flow**

1. A logged-in customer submits the contact form.
2. `ContactController@store` ignores the request if its `submission_token` was already used, so a double-click cannot create a duplicate.
3. It looks for the customer's existing thread, which is their oldest `messages` row.
4. If none exists, it creates one, storing the first text in `messages.message` and setting `unread_by_admin`.
5. If one exists, the text is appended to `message_replies` with `sender = 'user'`, and `unread_by_admin` and `updated_at` are updated.
6. Admin replies are saved with `sender = 'admin'` and set `unread_by_user`. The admin inbox lists one conversation per customer, sorted by most recent activity (`updated_at`).

Deleting a customer removes their `messages` rows, because `messages.user_id` is a cascading foreign key. Their orders are kept: `orders.user_id` uses `nullOnDelete()`, and the admin order history shows them as **"Deleted User"**. `message_replies.message_id` is indexed but is not a foreign key, so deleting a conversation from the admin inbox removes its replies in code.
---

## Syllabus Requirement Mapping

| Requirement | Where it is in the project |
| --- | --- |
| Prepared Statements | Laravel's Eloquent ORM (e.g., `where('id', $id)`) automatically uses PDO prepared statements to prevent SQL injection. |
| Output Escaping (`htmlspecialchars`) | Handled via Blade's `{{ $variable }}` syntax on all views. |
| Server-Side Validation | Found in `ProductController` and `OrderController` using `$request->validate()`. |
| Custom Functions | Located in `app/Helpers/CustomFunctions.php`. |
| File Handling / Uploads | Handled in `Admin\ProductController` via `$request->file('image')->store()`. |

---

## Changelog

### 2026-12-04

- Unified customer messaging into one chronological thread per customer
- Added a **"Deleted User"** fallback in the admin order history when a customer is deleted (`orders.user_id` uses `nullOnDelete`)
- Checkout now blocks users without a saved shipping address
