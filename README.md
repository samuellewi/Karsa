# Karsa

### Student Collaboration Forum Platform

Karsa is a student collaboration platform designed to create an interactive learning environment where students can share knowledge, exchange ideas, ask questions, and collaborate with other students.

Built to encourage peer-to-peer learning and support **SDG 4: Quality Education**.

---

## About The Project

Karsa aims to make academic collaboration more accessible by providing a space where students can connect, discuss topics, and help each other solve academic challenges.

Through discussion forums and collaborative spaces, students can discover new perspectives, share resources, and build meaningful academic connections.

## Features

- **User Authentication** - User registration, login, and logout.
- **Discussion Forum** - Create and participate in academic discussions.
- **Post Management** - Share questions, ideas, and information.
- **Forum Categories** - Organize discussions based on topics.
- **Student Collaboration** - Encourage students to connect and exchange knowledge.

_Note: Features are subject to ongoing development._

## Tech Stack

| Technology   | Purpose                      |
| ------------ | ---------------------------- |
| Laravel 13   | Backend Framework            |
| PHP          | Backend Programming Language |
| Blade        | Frontend Templating          |
| Tailwind CSS | UI Styling                   |
| JavaScript   | Frontend Interactivity       |
| PostgreSQL   | Database                     |
| Supabase     | Cloud Database Hosting       |
| Vite         | Frontend Build Tool          |

## Getting Started

### Prerequisites

Make sure you have installed:

- PHP 8.4.1 or later
- Composer
- Node.js & npm
- Git

Make sure the following PHP extensions are enabled:

- pdo_pgsql
- pgsql
- intl
- mbstring

Access to the team's Supabase project and database credentials is also required.

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/samuellewi/Karsa.git
```

**2. Navigate to the project directory**

```bash
cd Karsa
```

**3. Install project dependencies**

```bash
composer install
npm ci
```

**4. Set up environment configuration**

For Windows (PowerShell):

```powershell
Copy-Item .env.example .env
```

For macOS/Linux:

```bash
cp .env.example .env
```

Skip this step if the `.env` file already exists.

**5. Generate application key**

```bash
php artisan key:generate
```

**6. Configure the database**

Karsa uses PostgreSQL hosted on Supabase as its shared development database.

Open the team's Supabase project, click **Connect**, and select the Session pooler connection method.

Use the connection parameters provided by Supabase to update your local `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=your-supabase-pooler-host
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.your-project-ref
DB_PASSWORD="your-database-password"
DB_SSLMODE=require
```

Replace the placeholders with the actual database credentials provided privately by the team.

**Important:** Never commit or push your `.env` file, database password, or application key to GitHub.

**7. Configure session and cache**

For local development, Karsa uses file-based session and cache storage to reduce unnecessary database requests to Supabase.

Make sure your local `.env` contains the following configuration:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=database
```

If you already have an existing `.env` file, update these values manually.

This configuration helps reduce authentication delays and database connection timeouts while keeping user data stored in Supabase.

Login and registration rate limiting will use the local file cache.

These settings are intended for local development. Production session and cache configuration will be determined separately.

Clear the configuration cache:

```bash
php artisan config:clear
```

Verify the database connection:

```bash
php artisan db:show
```

**8. Run database migrations**

Check the migration status:

```bash
php artisan migrate:status
```

If migrations have not been applied, coordinate with the team before running:

```bash
php artisan migrate
```

Since the development database is shared, do not run destructive commands such as `migrate:fresh`, `migrate:reset`, or `db:wipe` without team approval.

**9. Start the development servers**

Terminal 1:

```bash
npm run dev
```

Terminal 2:

```bash
php artisan serve
```

Access the application at:

http://127.0.0.1:8000

## Authentication

Karsa uses Laravel's built-in authentication system with the shared Supabase PostgreSQL database.

The current authentication features include:

- User registration with input validation.
- Unique email validation.
- Secure password hashing.
- User login and logout.
- Session regeneration after successful login.
- CSRF protection.
- Guest and authenticated user middleware.
- Separate rate limiting for login and registration.
- Dynamic user information in the sidebar and topbar.

Login and registration are each limited to five requests per minute per guest IP address for the application domain.

Guests can browse public pages, while authentication is required to access the Create Post and Create Forum pages.

Email verification, password recovery, and Remember Me functionality are not yet implemented.

## Project Status

**Currently Under Development**

Karsa is an ongoing project. New features and improvements are being developed as part of its development process.

## Project Vision

To create a collaborative academic environment where students can learn from one another, share knowledge, and grow together.

---

**Karsa** | Learn Together, Grow Together.
