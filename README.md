# Project Management System (PMS)

A Laravel web application for managing projects and their financial records: project tracking, project-level user access, expenses and expense categories, bill collections with supporting documents, user administration, and role-based permissions.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Application Structure](#application-structure)
- [Data Model](#data-model)
- [Roles and Permissions](#roles-and-permissions)
- [Requirements](#requirements)
- [Installation](#installation)
- [Using the Included SQL Export](#using-the-included-sql-export)
- [Running the Application](#running-the-application)
- [Testing and Code Quality](#testing-and-code-quality)
- [Useful Commands](#useful-commands)
- [Security Notes](#security-notes)
- [License](#license)

## Overview

The PMS is built on the Laravel 13 Livewire starter kit. The project, expense, bill collection, user and role modules are implemented as standard Laravel controllers with Blade views. Authentication is handled by Laravel Fortify, and access to each module action is controlled by Spatie Laravel Permission.

The development environment uses PHP 8.4.28 and MariaDB 10.11.19 (XAMPP on Windows). Node.js and npm are used only to install and build frontend assets.

## Features

### Dashboard (`/dashboard`)
- Total users and total projects.
- Project counts by status: ongoing, running and complete.
- Total project budget (sum of project costs).
- List of running projects.

### Project Management
- Create and edit projects (tender ID, reference number, project name, start and end dates, project cost, and related details).
- Project lists: all, ongoing, running, progress and complete.
- Change status: pending/ongoing (1), running/accepted (2), complete (3).
- Update project progress.
- Project details page (`/manage-project/{id}`).
- Project-wise user access: assign users to projects; users see their assigned projects at `/projects`.
- Trash, restore and permanently delete projects.

### Expense Management
- Expense categories: create, edit, trash, restore, permanently delete.
- Expenses: create, view, edit, trash, restore, permanently delete.
- Each expense is linked to a project and a category, with amount, date and an optional invoice file.
- Invoices are stored in `public/upload/expenses/`.

### Bill Collection Management
- Create, view, edit, print, trash, restore and permanently delete bill collections.
- Fields: project, billing date, requested by, amount, payment method, cash memo, bank name, account name and account number.
- Upload multiple supporting documents per bill collection (jpg, jpeg, png, gif, webp, pdf, doc, docx, xls, xlsx, ppt, pptx, txt, csv; max 10 MB each). Documents are stored in `public/upload/document/{bill_collection_id}/`.
- The view and print pages show all collections for the same project, the total collected, and the amount in words (using `kwn/number-to-words`).

### User Management
- List, create and edit users (name, post/designation, email, phone, optional photo).
- Change a user's password.
- Trash, restore and permanently delete users.
- User photos are stored in `public/upload/users/`.

### Roles and Permissions (Administrator only)
- Create roles and permissions; delete them (the `Administrator` role cannot be deleted).
- Assign a role to a user.
- Set the permissions of each role.
- Give individual users extra permissions.

### Authentication and Account Settings
Laravel Fortify is configured with these features (`config/fortify.php`):
- Login and logout
- Registration
- Password reset
- Email verification
- Two-factor authentication (with confirmation and password confirmation)
- Passkeys (with password confirmation)

Login is rate-limited to 5 attempts per minute per email and IP. Account settings pages are at `/settings/profile`, `/settings/appearance` and `/settings/security`.

## Technology Stack

| Component | Technology | Locked version |
|---|---|---|
| Language | PHP (`^8.3` required) | 8.4.28 in development |
| Framework | Laravel | 13.45.0 |
| Database | MySQL / MariaDB | MariaDB 10.11.19 in development |
| Authentication | Laravel Fortify | 1.44.0 |
| Passkeys | Laravel Passkeys (via Fortify) / `@laravel/passkeys` | 0.3.0 / 0.2.0 |
| Roles and permissions | Spatie Laravel Permission | 8.6.1 |
| Auth and settings UI | Livewire, Flux | 4.4.11, 2.22.0 |
| Module UI | Blade with a Bootstrap and jQuery admin template in `public/assets` | |
| Amount in words | kwn/number-to-words | 3.0.1 |
| Starter-kit UI styling | Tailwind CSS | 4.3.5 |
| Asset build | Vite Plus with Laravel Vite Plugin | vite-plus 1.8.0, laravel-vite-plugin 3.2.1 |
| Tests and quality | Pest, Larastan (PHPStan level 7), Laravel Pint | 5.3.7, 3.16.0, 1.32.3 |

Versions are taken from `composer.lock` and `package-lock.json`.

## Application Structure

```text
pms/
├── app/
│   ├── Actions/Fortify/        # CreateNewUser, ResetUserPassword
│   ├── Concerns/               # Password and profile validation rules
│   ├── Http/Controllers/       # Project, Expenses, BillCollection, User, Role controllers
│   ├── Livewire/Actions/       # Logout action
│   ├── Models/                 # Eloquent models
│   └── Providers/              # AppServiceProvider, FortifyServiceProvider
├── bootstrap/app.php           # Routing and Spatie middleware aliases (role, permission, role_or_permission)
├── config/                     # Laravel, Fortify and permission configuration
├── database/
│   ├── factories/              # UserFactory
│   ├── migrations/             # Schema migrations
│   └── seeders/                # DatabaseSeeder, RolePermissionSeeder
├── public/
│   ├── assets/                 # Admin template CSS, JS, images and fonts
│   ├── build/                  # Compiled Vite assets
│   └── upload/                 # users/, expenses/, document/ uploads
├── resources/
│   ├── css/app.css
│   ├── js/app.js, passkeys.js
│   └── views/
│       ├── master.blade.php    # Main layout for the PMS modules
│       ├── dashboard.blade.php
│       ├── project/  expenses/  bill-collection/  users/  role/
│       ├── auth/               # Login page shown at "/"
│       └── pages/              # Fortify auth pages and Livewire settings pages
├── routes/
│   ├── web.php                 # Dashboard and module routes
│   ├── settings.php            # Settings pages and passkey discovery route
│   └── console.php
├── tests/Feature, tests/Unit   # Pest tests
├── .github/workflows/tests.yml # CI workflow
├── .env.example
├── composer.json / composer.lock
├── package.json / package-lock.json
├── phpstan.neon, pint.json
├── pms.sql                     # phpMyAdmin database export
└── vite.config.js
```

## Data Model

| Table | Model | Notes |
|---|---|---|
| `users` | `User` | name, post, email, phone, image, status, soft deletes; uses `HasRoles` |
| `projects` | `Project` | status `1`=Ongoing, `2`=Running, `3`=Finished; `user` and `update_user` store user IDs; soft deletes |
| `project_permissions` | `ProjectPermission` | links `project_id` and `user_id`; soft deletes |
| `expenses` | `Expenses` | `project` stores the project ID, `expense_type` stores the category ID; soft deletes |
| `expenses_categories` | `ExpensesCategory` | soft deletes |
| `bill_collections` | `BillCollection` | `project_name` stores the project ID; status `1`=Pending, `2`=Approve; soft deletes |
| `bill_collection_docs` | `BillCollectionDoc` | `bill_collection_id`, stored file name |

Relationships are defined in the Eloquent models. Apart from the Spatie and passkey tables, the migrations do not declare database foreign-key constraints.

Other tables: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `passkeys`, and the Spatie tables `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`.

The migrations do not create a `sessions` table or a `password_reset_tokens` table. Use the file session driver as shown in the Installation section.

## Roles and Permissions

`RolePermissionSeeder` creates 49 permissions named `module.action`:

| Module | Actions |
|---|---|
| `dashboard` | view |
| `users` | view, create, edit, update-password, trash, restore, force-delete |
| `roles` | view, create, edit, delete, assign-to-users, manage-permissions, assign-extra-permissions |
| `projects` | view, view-all, view-assigned, create, edit, change-status, update-progress, complete, trash, restore, force-delete, manage-user-access |
| `expenses` | view, create, edit, trash, restore, force-delete |
| `expense-categories` | view, create, edit, trash, restore, force-delete |
| `bill-collections` | view, create, edit, view-document, upload-document, delete-document, print, trash, restore, force-delete |

It creates four roles:

| Role | Permissions |
|---|---|
| Administrator | All 49 permissions |
| Project Manager | Dashboard; all project permissions (view, view-all, create, edit, change status, progress, complete, trash, restore, force-delete, manage user access) |
| Accountant | Dashboard; projects view and view-assigned; expenses view/create/edit/trash/restore; expense categories view/create/edit; bill collections view/create/edit/view-document/upload-document/delete-document/print/trash/restore |
| Employee | Dashboard; projects view-assigned |

Module routes in `routes/web.php` are protected with the `permission:` middleware, and the sidebar in `master.blade.php` shows menu items with `@can`. The role-management routes (`/role-manager` and related) use the `role:Administrator` middleware.

The seeder is safe to run more than once: it uses `firstOrCreate` and `syncPermissions`.

### Assigning the Administrator role

If `ADMIN_EMAIL` is set in `.env`, the seeder gives the `Administrator` role to the existing user with that email (replacing any other roles that user has). It does not create the user.

```dotenv
ADMIN_EMAIL=admin@example.com
```

Register or create the user first, then run:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

Users who register themselves receive no role until an Administrator assigns one.

## Requirements

- PHP 8.3 or later, with the extensions required by Laravel (including `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer 2
- MySQL or MariaDB
- Node.js and npm
- Git (optional)

XAMPP can be used on Windows to provide Apache, PHP and MariaDB.

## Installation

### 1. Get the source

```bash
git clone https://github.com/RadioheadMamun/PMS.git
cd PMS
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create `.env`

```bash
cp .env.example .env          # macOS / Linux
Copy-Item .env.example .env   # Windows PowerShell
```

### 4. Configure `.env`

`.env.example` defaults to SQLite and to the `database` driver for sessions, cache and queue. For this project, use MySQL/MariaDB and file-based drivers, matching the development setup:

```dotenv
APP_NAME="Project Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pms
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

ADMIN_EMAIL=
```

### 5. Create the database

```sql
CREATE DATABASE pms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Generate the application key

```bash
php artisan key:generate
```

### 7. Migrate and seed

```bash
php artisan migrate
php artisan db:seed
```

`DatabaseSeeder` runs `RolePermissionSeeder`.

### 8. Make the upload folders writable

Make sure these folders exist and the web server can write to them:

```text
public/upload/users
public/upload/expenses
public/upload/document
```

### 9. Install and build frontend assets

```bash
npm install
npm run build
```

Vite entry points (`vite.config.js`): `resources/css/app.css`, `resources/js/app.js`, `resources/js/passkeys.js`. Output goes to `public/build`. For development, run `npm run dev` and keep it running.

## Using the Included SQL Export

`pms.sql` is a phpMyAdmin export of the `pms` database (MariaDB 10.11.19). It contains table structures and sample records. To use it instead of step 7:

1. Create an empty `pms` database.
2. In phpMyAdmin, select the database, choose **Import**, and select `pms.sql`.
3. Check the database settings in `.env`, then start the application.

Use either migrations or the SQL import for a database, not both.

## Running the Application

```bash
php artisan serve
```

Open http://127.0.0.1:8000. The root URL shows the login page. After login, users are taken to `/dashboard` and see only the menu items and pages their permissions allow.

## Testing and Code Quality

Pest tests are in `tests/Feature` (authentication, email verification, password confirmation, password reset, registration, two-factor challenge, dashboard, profile and security settings) and `tests/Unit`. These come from the Laravel starter kit; the PMS modules do not have dedicated tests yet.

```bash
php artisan test
composer lint          # Pint: format PHP files
composer lint:check    # Pint: check formatting only
composer types:check   # PHPStan / Larastan, level 7
composer test          # config:clear, lint:check, types:check, then php artisan test
```

A GitHub Actions workflow (`.github/workflows/tests.yml`) runs on pushes to `main` and on pull requests.

## Useful Commands

| Command | Purpose |
|---|---|
| `php artisan serve` | Start the development server |
| `php artisan migrate` | Run migrations |
| `php artisan migrate:status` | Show migration status |
| `php artisan db:seed` | Run `DatabaseSeeder` |
| `php artisan db:seed --class=RolePermissionSeeder` | Re-run the roles and permissions seeder |
| `php artisan route:list` | List routes |
| `php artisan permission:cache-reset` | Clear Spatie's permission cache |
| `php artisan optimize:clear` | Clear cached config, routes and views |
| `npm run dev` / `npm run build` | Run or build frontend assets |

## Security Notes

- Keep `.env` private and out of version control (it is already in `.gitignore`).
- `pms.sql` contains real user records. Do not publish it or share it outside the team.
- Files in `public/upload/` are served directly by the web server.
- Set `APP_ENV=production` and `APP_DEBUG=false` in production, and serve the site over HTTPS (required for passkeys).
- Give each user only the role and permissions they need.

## License

`composer.json` declares the MIT license (inherited from the Laravel starter kit). Confirm the license for the project and for the admin template in `public/assets` before redistributing.
