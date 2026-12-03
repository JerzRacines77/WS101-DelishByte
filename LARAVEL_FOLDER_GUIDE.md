# Laravel Project Folder Guide

This guide explains the purpose of the main folders in this Laravel application.

## Can you explain to me what is the use of the tests/Feature and tests/Unit folders?

### What happens in the tests/Feature folder?

Feature tests verify larger application behavior from the HTTP or user perspective.

They can test:

- Opening a page
- Logging in or registering
- Submitting a form
- Creating database records
- Redirecting after an action
- Showing validation errors

Example:

```php
public function test_login_page_is_displayed(): void
{
    $response = $this->get('/login');

    $response->assertStatus(200);
}
```

### What does the tests/Unit folder do?

Unit tests verify small, isolated pieces of code, such as one method, helper, service, or calculation.

Deleting a test folder removes the test files inside it. The application can continue running, but automated coverage for those tests is lost.

Run the tests:

```bash
php artisan test
```

Run only unit tests:

```bash
php artisan test --testsuite=Unit
```

## What is the purpose of the storage/framework folder?

`storage/framework` contains Laravel-generated temporary files.

Common subfolders include:

- `cache/` - framework and application cache data
- `sessions/` - file-based session data
- `views/` - compiled Blade templates
- `testing/` - temporary testing files
- `logs/` - technical errors and exceptions written to `storage/logs/laravel.log` using Laravel's logging system, keeping raw errors hidden from the user

Laravel may recreate these files automatically. The server must have permission to write to this directory.

Restore or rebuild framework cache files with:

```bash
php artisan optimize:clear
php artisan optimize
```

## How do the routes folder and web.php work?

The `routes` folder maps URLs and console commands to application behavior.

### What does routes/web.php do?

Contains routes for browser users. A route specifies an HTTP method, URL, controller method, route name, and optional middleware.

Example:

```php
Route::get('/menu', [ProductController::class, 'menu'])->name('menu');
```

This route:

- Accepts a browser `GET` request
- Matches `/menu`
- Calls `ProductController::menu()`
- Can be referenced by the name `menu`

The public routes include pages such as Home, About, Menu, and Contact. Guest routes include login and registration. The `auth` route group contains customer account, cart, checkout, and message features. Admin routes are grouped under `/admin`.

HTTP methods commonly used are `GET`, `POST`, `PATCH`, `PUT`, and `DELETE`.

### What does routes/console.php do?

Defines custom Artisan command-line commands instead of browser routes.

The project includes an example command named `inspire`:

```bash
php artisan inspire
```

### How does middleware know whether someone is a guest, logged-in user, or admin?

Middleware runs before or after a route's controller and can stop or modify a request.

The main middleware types in this project are:

- `guest` - permits users who are not logged in
- `auth` - requires a logged-in customer
- `throttle` - limits repeated requests, such as login attempts
- `AdminOnly` - permits only an authenticated administrator

For example:

```php
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
});
```

Laravel cannot identify a user simply from the URL. Authentication middleware checks Laravel authentication guards and the current session.

Customers use the `web` guard. The login process calls `Auth::attempt()`, then Laravel stores the authenticated user in the session. Admins use the separate `admin` guard. `AdminOnly` checks that the authenticated model is an `Admin`, not a regular `User`.

## What is the resources folder used for?

The `resources` folder contains frontend source files and Blade view templates.

### Is resources/views the frontend or the PHP logic side?

Contains HTML templates with `.blade.php` filenames. Blade files can contain HTML, loops, conditions, and display variables.

Example:

```blade
<h1>{{ $product->name }}</h1>

@if(auth()->check())
    <p>Welcome, {{ auth()->user()->name }}</p>
@endif
```

Blade templates are rendered on the server before HTML is sent to the browser. Major database operations and business logic should remain outside the view.

### What is resources/js used for?

Contains frontend JavaScript source code.

### What is resources/css used for?

Contains frontend CSS source code.

The compiled assets are normally placed in `public/build` by Vite.

## Why is the public folder important?

The `public` folder is the Laravel web document root. It contains files that should be accessible directly through a browser.

Common contents include:

- `index.php` - Laravel's application entry point
- `build/` - compiled CSS and JavaScript
- Images and other public downloads
- Server rewrite and favicon files

Only public assets should be stored here. Sensitive application files, such as `.env`, `app/`, `routes/`, `config/`, and `database/`, must remain outside `public`.

## How does the database folder handle migrations and seeders?

The `database` folder manages database structure and initial data.

### What do the database migration files explain and do?

Migrations are instructions for creating or changing database tables.

Each migration has:

- `up()` - applies the change
- `down()` - reverses the change

Example:

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name', 100);
    $table->string('email', 100)->unique();
});
```

Run migrations:

```bash
php artisan migrate
```

Undo the latest migration:

```bash
php artisan migrate:rollback
```

Recreate all tables:

```bash
php artisan migrate:fresh
```

The migration files in this project cover:

1. Creating the users table.
2. Creating the administrator table.
3. Creating the products table.
4. Creating the shopping cart table.
5. Creating the orders table.
6. Creating the messages table.
7. Creating database-backed sessions.
8. Adding product hiding through `hidden_at`.
9. Adding order-history status through `cleared_at`.
10. Adding avatar filenames for users and administrators.
11. Adding message timestamps and unread indicators.
12. Creating the message reply table.
13. Combining duplicate cart entries and preventing the same product from appearing twice in one user's cart.
14. Adding unique submission tokens to messages and replies.
15. Creating foreign-key relationships between users, products, carts, orders, and messages.
16. Creating order items that preserve the name, price, quantity, and image used in a completed purchase.

The `orders` table migration uses `nullOnDelete()` for the `user_id` foreign key. This fulfills relational-integrity requirements while preserving the order history and other financial records when a user account is deleted.

Use `migrate:fresh` carefully because it deletes all existing table data.

### What do database seeders do?

Seeders insert actual records into tables.

A migration creates the structure of a table, while a seeder fills it with initial or demonstration data.

Common uses include:

- Creating a default administrator
- Loading sample products
- Preparing demo data
- Establishing required settings or categories

`DatabaseSeeder.php` is the main seeder. `AdminSeeder.php` creates an administrator record.

Run seeders:

```bash
php artisan db:seed
```

Recreate and seed the database:

```bash
php artisan migrate:fresh --seed
```

This command deletes existing database data, recreates the tables, and then inserts seeded records.

The SQLite database file, when enabled, is stored as `database/database.sqlite`.

## What is the config folder and how does it use the .env file?

The `config` folder contains PHP files that configure Laravel and its services.

Examples include:

- `app.php` - application name, environment, debugging, URL, locale, and encryption key
- `auth.php` - authentication guards and password resets
- `database.php` - database connections
- `session.php` - session storage and lifetime
- `cache.php` - cache storage
- `filesystems.php` - file storage disks
- `mail.php` - email configuration
- `queue.php` - background queue configuration
- `logging.php` - application logging
- `services.php` - external service configuration

Config values commonly come from `.env`:

```php
'name' => env('APP_NAME', 'Laravel'),
```

The `.env` file contains environment-specific secrets and settings such as database credentials, app keys, admin seeder passwords, mail settings, session storage, and cache storage. It should never be committed or exposed publicly.

Clear or rebuild cached configuration with:

```bash
php artisan config:clear
php artisan config:cache
```

This centralized config folder (which reads from the .env file) fulfills the syllabus requirement of keeping database credentials in one config file rather than scattering them through the application code.

## How does the bootstrap folder start the application?

The `bootstrap` folder starts and prepares Laravel.

### What does bootstrap/app.php configure?

Creates the Laravel application and registers:

- Browser routes
- Console routes
- Global middleware configuration
- Exception-rendering behavior
- The `/up` health route

### What does bootstrap/providers.php do?

Lists service providers registered by the application. This project registers `AppServiceProvider`.

### What is stored in bootstrap/cache?

Stores generated framework caches for packages and service providers. These files are generated and should not be edited manually.

## What is inside the app folder (Controllers, Middleware, Models)?

The `app` folder contains most of the application's PHP business logic.

### What do the app/Http/Controllers folders do?

Controllers receive requests and coordinate validation, database operations, and responses.

Examples include:

- `AuthController` - customer registration and login
- `CartController` - cart operations
- `OrderController` - checkout and orders
- `PageController` - Home, About, and Menu pages
- `Admin/` - administrator panel operations

### What does app/Http/Middleware do?

Contains request filters. `AdminOnly.php` allows only authenticated administrator users into protected admin routes.

### What do the app/Models folders represent?

Models represent database tables and relationships.

Examples include `User`, `Admin`, `Product`, `Cart`, `Order`, `Message`, `MessageReply`, and `OrderItem`.

Models can provide relationships, such as a user having many cart items, orders, and messages.

### What does app/Providers do?

Contains Laravel service providers that register or start application services.

`AppServiceProvider.php` is registered in this project. The `boot()` method includes a production check (`if (config('app.env') === 'production')`) that uses `URL::forceScheme('https')` to ensure all routes and form submissions use secure HTTPS connections when deployed to Railway.

### What is app/Helpers used for?

Contains reusable project helper functions.

### What is app/Support used for?

Contains supporting application classes. In this project, `Avatars.php` handles profile-avatar behavior and URLs.

## How do all these Laravel folders work together in a request?

```text
Browser URL
    |
    v
public/index.php
    |
    v
bootstrap/app.php
    |
    v
routes/web.php
    |
    v
Middleware
    |
    v
Controller
    |
    v
Model or database
    |
    v
Blade view
    |
    v
HTML response
```

## How does Laravel fulfill the syllabus requirements?

Although this project uses Laravel with instructor approval, the core plain PHP requirements from the syllabus are fulfilled by Laravel's underlying architecture.

| Syllabus Requirement | Laravel Equivalent |
| --- | --- |
| **Prepared Statements (SQL Injection prevention):** | Laravel's **Eloquent ORM** automatically uses PDO prepared statements for all queries (e.g., `Product::find($id)`). |
| **Output Escaping (XSS prevention):** | **Blade Templates** automatically apply `htmlspecialchars()` whenever using the `{{ $variable }}` syntax. |
| **Access Control / Role Checks:** | **Middleware** (specifically `AdminOnly.php`) intercepts requests before they reach the controller to ensure only authenticated admins can access admin routes. |
| **Server-Side Validation:** | **Controller Validation** (`$request->validate()`) handles all input checking before database insertion. |
| **Custom Functions with Parameters:** | These are located in **`app/Helpers/CustomFunctions.php`** and autoloaded via Composer. |
| **Relational Integrity / Foreign Keys** | **Migrations (`nullOnDelete`)** preserve order history even when a user account is deleted, preventing data loss. |
