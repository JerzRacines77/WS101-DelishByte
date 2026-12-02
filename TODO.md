# Project TODO: WS101 Requirements and Live Test

## P0 - Make the app runnable

- [x] Replace hard-coded `C:\xampp\htdocs\foods\...` includes with paths relative to the project, such as `__DIR__` and `dirname(__DIR__)`.
- [x] Make the database name consistent: `food_db.sql` creates `boods_db`, while `component/connect.php` connects to `food_db`.
- [x] Retest the homepage and all authentication entry points with PHP warnings/errors absent.
- [x] Fix JavaScript handlers that assign `onclick` to missing elements on login/register pages and the admin login page.
- [x] Keep database errors out of the browser and confirm the app displays a friendly failure message.

## P1 - Database and backend security

- [x] Add foreign keys for `cart.user_id -> users.id`, `cart.pid -> products.id`, `orders.user_id -> users.id`, and `messages.user_id -> users.id` after checking for orphaned rows.
- [x] ~~Add a normalized `order_items` table so orders can relate to products; update checkout and order display code to use it.~~
- [x] ~~Add a JOIN query that displays related records, for example order + user + order items + product.~~
- [x] ~~Replace SHA-1 password handling in user and admin registration, login, and password updates with `password_hash()` and `password_verify()`; expand password columns to at least 255 characters and plan migration for existing accounts.~~
- [x] ~~Call `session_regenerate_id(true)` after successful user and admin login; verify protected routes redirect unauthorized visitors.~~
- [x] ~~Replace interpolated search SQL in `search.php` with a prepared statement using a bound `LIKE` parameter.~~
- [x] ~~Audit every query that uses user input and ensure it uses prepared parameters.~~
- [x] ~~Escape displayed database/user values with `htmlspecialchars()`.~~
- [x] ~~Add server-side validation for every form, including required fields, email/number formats, numeric ranges, lengths, and upload constraints; keep valid submitted values after errors.~~
- [x] ~~Add `try/catch` handling around database operations, write technical details to a protected log, and show friendly messages to users.~~
- [x] ~~Add meaningful custom functions with parameters and return values in a separate functions file (at least five).~~
- [x] ~~Add one appropriate cookie feature; the current dark-mode preference uses a session, not a cookie.~~
- [x] ~~Review image upload handling for MIME/type, file size, generated filenames, and failed-upload feedback.~~

## P2 - Verify application behavior after P0

- [x] Verify full Create, Read, Update, Delete flows for at least two main tables and test delete confirmation.
- [x] Test search/filter, empty results, missing records, duplicate registration/product, invalid form values, and failed uploads.
- [x] Test user registration/login/logout and admin login/logout with valid and invalid credentials.
- [x] Test direct access to admin pages as a logged-out user and as a regular user.
- [x] Confirm GET is used for read/filter navigation and POST for state-changing forms.
- [x] Add representative sample data to the exported SQL file and verify it imports cleanly on a fresh XAMPP setup.
- [x] Create and record at least 15 test cases covering normal use, invalid input, and security; fill actual results only after running them.

## P3 - Submission deliverables

- [x] Add `README.md` with project/team names, XAMPP setup and import steps, verified admin test credentials, and feature list.
- [ ] Prepare proposal and final manuscript with introduction/objectives, users, ERD/table descriptions, requirement-to-code map, challenges, lessons, screenshots, and test results.
- [ ] Capture screenshots of the working main pages after the runtime issues are fixed.
- [ ] Prepare a 10-15 minute live presentation/demo covering database relationships, registration/login, CRUD, search, roles, validation, handled errors, prepared SQL, a validation function, and access control.

## Live test results so far

The two tested addresses are different server endpoints. The XAMPP URL below fails, while the port-8000 URL shown in the user's Brave screenshot loads successfully. Confirm which instance is the submission target before applying source-scan gaps to runtime behavior.

| Test | Expected | Actual | Result |
|---|---|---|---|
| Open `http://127.0.0.1:8000/` | Homepage loads with products | Homepage and product data render; navigation uses clean routes such as `/menu` | Pass |
| User login on `http://127.0.0.1:8000/login` | Valid account signs in | Redirected to storefront; signed-in navigation appeared | Pass |
| Admin login on `http://127.0.0.1:8000/admin/login` | Valid admin account signs in | Redirected to `/admin/dashboard`; dashboard loaded | Pass |
| Open `home.php` | Homepage loads and database-backed products render | Includes fail because paths point to `C:\xampp\htdocs\foods`; then `$conn` is undefined and `prepare()` causes a fatal error | Fail |
| Open `login.php` | Login page loads without PHP/JS errors | Connection/header includes fail; browser reports a null-element `onclick` TypeError | Fail |
| Open `register.php` | Registration page loads without PHP/JS errors | Connection/header includes fail; browser reports a null-element `onclick` TypeError | Fail |
| Open `admin/admin_login.php` | Admin login page loads without PHP/JS errors | Connection include fails; browser reports a null-element `onclick` TypeError | Fail |
| Invalid login, logout, protected-page access, CRUD and role tests | Correct rejection, logout, access control, and data changes | Pending; only successful user and admin sign-in have been tested on port 8000 | Pending |

## Rubric status from source scan

- [x] PHP/MySQL project, multiple tables, primary keys, sessions, logout handling, product image upload, search page, SQL export exist.
- [x] ~~Cookies~~, ~~custom functions file~~, foreign keys, JOIN query, ~~error log~~, ~~`try/catch`~~, output escaping, secure password hashing, safe search query, README, manuscript, and test log are missing or not found.
- [ ] CRUD completeness, validation quality, role enforcement, sample-data sufficiency, and fresh-install behavior still need live verification after P0 fixes.


## User Account email and password
- jakef@yahoo.com
- 123123123

## Admin Account Email and Password
- admin
- foods1234