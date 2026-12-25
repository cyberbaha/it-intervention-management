# Plateforme d'intervention et de dépannage informatique

A Laravel web application for managing IT intervention requests, the computer equipment inventory, and a troubleshooting knowledge base. The interface is in French and provides role-based access for employees, technicians, and administrators.

> **Author:** Baha Salhi
>
> **Project:** PFE (Projet de Fin d'Études)

## Overview

The platform centralizes IT support requests and equipment tracking in a single application:

- Employees submit intervention requests, attach their own equipment, and follow resolution progress.
- Technicians work on assigned interventions, advance their status through the workflow, and record technical actions.
- Administrators supervise all interventions, assign technicians, manage users, equipment, and knowledge base articles, and monitor activity through an analytics dashboard.

The application includes authentication, email verification, role-based authorization, server-side validation, search and filtering, pagination, and a knowledge base. Public self-registration is intentionally disabled; accounts are created by administrators.

## Features

### Intervention Requests
- Create requests with a title, description, priority, and optional equipment link.
- Priorities: `Faible`, `Moyenne`, `Haute`, `Critique`.
- Controlled status workflow: `En attente` → `En cours` → `Terminée`.
- Completion date recorded automatically when an intervention becomes `Terminée`.
- Search, filtering, sorting, and pagination.
- Assigned technicians can update their interventions, advance the status, and add technical actions (`intervention_actions`).
- Administrators can view and supervise all interventions, reassign a technician, and delete interventions with their action history.

### Equipment Management
- Track equipment with name, category, description, inventory code, brand, model, serial number, acquisition date, status, and assigned user.
- Authenticated users can browse equipment in read-only mode.
- Employees can only link their own assigned equipment when creating an intervention request.
- Administrators can create, update, and delete equipment. Deletion is blocked while an intervention references the equipment.

### User Management
- Three roles: `Employé`, `Technicien`, and `Administrateur`.
- Administrators can create, view, update, and delete user accounts.
- Safeguards prevent administrators from removing their own administrator role or deleting their own account.
- Accounts created by an administrator are marked as email-verified.

### Knowledge Base
- Articles with a title, category, problem description, and step-by-step solution.
- Categories include `Général`, `Matériel`, `Réseau`, `Système`, `Logiciel`, `Messagerie`, `Imprimante`, `Sécurité`, and `Autre`.
- Readable by all authenticated users.
- Only administrators can create, update, and delete articles.

### Dashboards
- **Employee:** personal intervention overview and statistics.
- **Technician:** assigned interventions with stats, filters, and priority/date sorting.
- **Administrator:** supervision of all interventions and an analytics dashboard with Chart.js charts.

### Additional Modules
- Technical action history linked to interventions and their authors.
- Email verification flow with `MustVerifyEmail`; protected routes require a verified email address.
- Password reset and password confirmation flows.
- Server-side form validation, CSRF protection, and Laravel policies for resource authorization.
- Optional logo: `resources/views` displays `public/images/cofat-logo.png` when that file exists.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 7.4+, Laravel 8.75 |
| Authentication | Laravel Breeze 1.6 (session-based), Laravel Sanctum 2.11 |
| Database | MySQL |
| Views | Laravel Blade |
| Frontend | Bootstrap 5.3.3, Chart.js 4.4.3 (vendored in `public/vendor`) |
| Testing | PHPUnit 9.5 |

Bootstrap and Chart.js are served locally from `public/vendor`; the application does not depend on a CDN. Node.js and Laravel Mix are only required if you modify the frontend source files under `resources/css` and `resources/js`.

## Requirements

- PHP 7.4 or newer with the standard Laravel extensions (`openssl`, `pdo`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- Composer 2
- MySQL 5.7+ or MySQL 8
- Node.js and npm (optional, for rebuilding frontend assets)

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url> intervention-platform
   cd intervention-platform
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and generate the application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. Create the MySQL databases:

   - `helpdesk_parc` for the application.
   - `helpdesk_parc_test` for automated tests.

5. Configure the database connection in `.env`:

   ```dotenv
   APP_NAME="Plateforme d'intervention et de dépannage informatique"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=helpdesk_parc
   DB_USERNAME=root
   DB_PASSWORD=

   # Required only for the demo seeder (minimum 12 characters)
   DEMO_PASSWORD=
   ```

6. Run the database migrations:

   ```bash
   php artisan migrate
   ```

   The migration `2026_12_25_000001_migrate_tickets_to_interventions.php` upgrades a legacy database:
   - legacy support requests are copied into the canonical `interventions` table with legacy statuses mapped to `En attente`, `En cours`, or `Terminée`;
   - legacy action history is copied into `intervention_actions`;
   - equipment receives `nom`, `categorie`, and `description`;
   - knowledge base articles receive a category.

7. Optional: load the demo dataset:

   ```bash
   php artisan db:seed
   ```

   `DEMO_PASSWORD` must be set to a value of at least 12 characters before running the seeder. The seeder does not contain a hardcoded password.

   > **Warning:** `DatabaseSeeder` deletes existing technical actions, interventions, equipment, knowledge base articles, and users before inserting demo data. Run it only on a development or demonstration database.

8. Start the local development server:

   ```bash
   php artisan serve
   ```

   Then open `http://localhost:8000`.

## Demo Accounts

After running `php artisan db:seed`, the following fictional accounts are available. All of them use the password defined by `DEMO_PASSWORD` in your local `.env` file.

| Role | Email |
| --- | --- |
| Administrateur | `admin@demo.local` |
| Technicien | `tech@demo.local`, `tech2@demo.local` |
| Employé | `employe@demo.local`, `employe2@demo.local`, `employe3@demo.local`, `employe4@demo.local`, `employe5@demo.local` |

No demo password is stored in the repository.

## Authentication and Access Control

- Public registration (`/register`) is disabled and returns `404`.
- Administrators create user accounts from `/admin/utilisateurs`.
- Users created by an administrator and users created by the demo seeder are automatically marked as email-verified.
- The migration `2026_12_25_000000_mark_existing_users_as_verified.php` marks pre-existing accounts as verified during upgrade so existing users are not locked out.
- Accounts with `email_verified_at = NULL` are redirected to `/verify-email` when accessing protected pages until their email address is verified.
- Configure a mailer in `.env` for password reset and email verification notifications. For local development, `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log`.

### Role Matrix

| Capability | Employé | Technicien | Administrateur |
| --- | :---: | :---: | :---: |
| Create intervention requests | Yes | Yes | Yes |
| View own intervention requests | Yes | Yes | Yes |
| View intervention detail | Own only | Own or assigned | Yes |
| Update an intervention | No | Assigned only | Yes |
| Change intervention status through workflow | No | Assigned only | Yes |
| Add technical actions | No | Assigned only | Yes |
| Reassign a technician | No | No | Yes |
| Delete an intervention | No | No | Yes |
| Browse equipment | Read-only | Read-only | Read-only |
| Manage equipment | No | No | Full CRUD |
| Manage users | No | No | Yes |
| Read knowledge base | Yes | Yes | Yes |
| Create/update/delete knowledge base articles | No | No | Yes |
| View technician dashboard | No | Yes | No |
| View admin supervision | No | No | Yes |
| View analytics dashboard | No | No | Yes |

## Project Structure

```text
app/
  Enums/Role.php                      Role constants
  Http/
    Controllers/                      Application controllers
    Middleware/CheckRole.php          Role-based route middleware
  Models/                             User, Equipement, Intervention, InterventionAction, BaseDeConnaissance
  Policies/                           Intervention and knowledge base authorization
database/
  factories/                          Model factories for tests and seed data
  migrations/                         Database schema and legacy data migration
  seeders/DatabaseSeeder.php          Fictional demo dataset
resources/
  views/                              Blade templates (French UI)
  lang/                               French and English validation messages
routes/
  web.php                             Protected application routes
  auth.php                            Login, password reset, and email verification routes
public/
  vendor/                             Locally vendored Bootstrap and Chart.js assets
  images/cofat-logo.png               Optional organization logo (displayed when present)
tests/
  Feature/                            Feature tests (authentication, roles, interventions, equipment, knowledge base, security)
  Unit/                               Unit tests
```

## Main Routes

| Path | Access | Purpose |
| --- | --- | --- |
| `/dashboard` | Authenticated | Role-aware dashboard redirect |
| `/interventions` | Authenticated | Employee's own intervention requests |
| `/interventions/creer` | Authenticated | Create a new intervention request |
| `/technicien/interventions` | Technicien | Assigned interventions dashboard |
| `/admin/interventions` | Administrateur | Global supervision |
| `/admin/dashboard` | Administrateur | Analytics dashboard |
| `/equipements` | Authenticated | Read-only equipment inventory |
| `/admin/equipements` | Administrateur | Equipment management |
| `/admin/utilisateurs` | Administrateur | User management |
| `/base-connaissance` | Authenticated | Knowledge base consultation |
| `/base-connaissance/creer` | Administrateur | Create a knowledge base article |

## Testing

Automated tests use PHPUnit with `RefreshDatabase` and target the MySQL database configured as `helpdesk_parc_test`.

1. Create the empty test database.

2. Ensure the test database credentials are available. `phpunit.xml` sets `APP_ENV=testing`, `DB_CONNECTION=mysql`, and `DB_DATABASE=helpdesk_parc_test`. You can provide the host, port, username, and password through a local `.env.testing` file (ignored by Git) or environment variables:

   ```dotenv
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Run the full test suite:

   ```bash
   php artisan test
   ```

4. Run a specific test class or filter tests:

   ```bash
   php artisan test --filter=RegistrationTest
   php artisan test --filter=InterventionTest
   ```

The test suite covers authentication, role restrictions, the intervention workflow, intervention authorization, equipment permissions, knowledge base permissions, dashboards, security safeguards, registration removal, and email verification enforcement.

## Security Notes

- `.env` and `.env.testing` are ignored by Git. Never commit real application keys, database passwords, SMTP credentials, or other secrets.
- The demo seeder reads its shared password from `DEMO_PASSWORD` and validates a minimum length of 12 characters.
- Passwords are hashed with Laravel's hasher; CSRF protection is enabled on web forms.
- Intervention updates, status changes, and knowledge base modifications are checked through Laravel policies in addition to route middleware.
- Intervention assignment is restricted to administrators, and the selected user must have the `Technicien` role.
- Employees can only attach equipment assigned to their own account when creating a request.
- Public account creation is disabled; administrator-created and seeded accounts are marked as verified.

## Useful Commands

```bash
php artisan migrate:fresh --seed     # Rebuild the development database with demo data (wipes data)
php artisan route:list               # Inspect registered routes
php artisan view:clear               # Clear compiled Blade views
php artisan optimize:clear           # Clear cached config, routes, views, and events
php artisan test                     # Run the automated test suite
composer dump-autoload               # Regenerate the Composer autoloader
```

## Author

**Baha Salhi**

This project was developed as part of a PFE (Projet de Fin d'Études).
