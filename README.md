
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
- **Post Creation** - Create posts with titles, categories, and content.
- **Post Tags** - Organize posts using up to seven unique tags.
- **Image Upload** - Attach up to five images per post using Supabase Storage.
- **Automatic Image Recovery** - Detect and clean up orphaned post images.
- **Forum Categories** - Organize discussions based on topics.
- **Student Collaboration** - Encourage students to connect and exchange knowledge.

_Note: Features are subject to ongoing development. The dynamic post feed, post editing, and post deletion are not yet implemented._

## Tech Stack

| Technology   | Purpose                           |
| ------------ | --------------------------------- |
| Laravel 13   | Backend Framework                 |
| PHP          | Backend Programming Language      |
| Blade        | Frontend Templating               |
| Tailwind CSS | UI Styling                        |
| JavaScript   | Frontend Interactivity            |
| PostgreSQL   | Database                          |
| Supabase     | Cloud Database and Object Storage |
| Vite         | Frontend Build Tool               |
| PHPUnit      | Automated Testing                 |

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
- fileinfo
- gd
- curl
- openssl

Access to the team's Supabase project, database credentials, and Storage credentials is also required.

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

Skip this step if a valid application key has already been configured.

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

**9. Configure Supabase Storage**

Karsa uses Supabase Storage to store post image attachments.

Add the following configuration to your local `.env` file:

```env
SUPABASE_URL=https://your-project-ref.supabase.co
SUPABASE_SECRET_KEY=your-supabase-secret-key
SUPABASE_STORAGE_BUCKET=post-images
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Obtain the required credentials privately from the team.

The shared `post-images` bucket has already been configured for the project. Team members do not need to create another bucket for regular development.

Never expose the Supabase secret key in frontend code, public repositories, screenshots, or client-side environment variables.

The Supabase secret key must only be used by the Laravel backend.

Clear the configuration cache after updating the environment:

```bash
php artisan config:clear
```

**10. Configure PHP upload settings**

The Create Post feature supports up to five image attachments, with a maximum size of 2 MB per image.

Locate your active PHP configuration file:

```bash
php --ini
```

Open the active `php.ini` file and make sure the following settings are configured:

```ini
upload_max_filesize = 3M
post_max_size = 16M
max_file_uploads = 20
max_execution_time = 180
```

These settings provide sufficient capacity for multiple image uploads and database operations during local development.

The application still enforces its own maximum image size of 2 MB per attachment.

Restart the Laravel development server after modifying `php.ini`.

Verify the required PHP extensions:

```bash
php -m
```

Verify the GD extension:

```bash
php --ri gd
```

**11. Start the development servers**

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

## Create Post

The Create Post feature allows authenticated users to share questions, discussions, knowledge, and collaboration opportunities.

### Post Requirements

| Field    | Requirement                              |
| -------- | ---------------------------------------- |
| Title    | Required, maximum 255 characters         |
| Category | Required, must be a valid category       |
| Content  | Required, maximum 10,000 characters      |
| Tags     | Optional, maximum 7 unique tags          |
| Tag Name | Maximum 50 characters per tag            |
| Images   | Optional, maximum 5 image attachments    |
| File Size| Maximum 2 MB per image                   |
| Format   | JPG, JPEG, PNG, and WebP                  |

### Post Categories

- Question
- Discussion
- Sharing
- Collaboration

### Tag Management

The Create Post feature supports:

- Adding and removing tags.
- Automatic lowercase normalization.
- Automatic removal of leading hashtag symbols.
- Duplicate tag prevention.
- Reuse of existing tags.
- Automatic association between posts and tags.

Tags are stored separately from posts and connected through a many-to-many database relationship.

### Image Upload

The image upload functionality includes:

- Multiple image selection.
- Drag-and-drop uploads.
- Image previews.
- Image attachment removal.
- Image count indicators.
- File size validation.
- File format validation.
- Duplicate image selection prevention.
- Unique UUID-based Storage filenames.
- Private Supabase Storage integration.

Post information is stored in the PostgreSQL database, while image files are stored in Supabase Storage.

Image paths are stored in the `post_images` table and associated with their corresponding posts.

### Backend Validation

Karsa implements both client-side and server-side validation.

Server-side validation ensures that invalid requests are rejected even when client-side validation is bypassed.

Post ownership is determined by the authenticated user rather than a user ID supplied through the request.

Database transactions are used to maintain consistency between posts, tags, and image references.

### Failure Handling

If a post submission fails, the application attempts to:

- Stop the publishing process.
- Roll back incomplete database transactions.
- Clean up image uploads associated with the failed submission.
- Preserve existing referenced images where applicable.
- Record relevant errors in the Laravel log.
- Return an error message to the user.

An additional orphaned image recovery system is available to handle files that could not be removed during immediate cleanup.

### Current Limitations

The Create Post feature currently supports creating general posts and storing their associated data.

The following functionality is planned for future development:

- Dynamic Home feed.
- Post image display.
- Post detail pages.
- Post editing.
- Post deletion.
- Post creation within specific forums.
- Post interactions, including comments, votes, and bookmarks.

Successfully published posts are stored in the database and redirect users to the Home page. However, newly created posts will not appear in the Home feed until dynamic post retrieval is implemented.

## Automatic Image Recovery

Karsa includes an orphaned image recovery system to maintain consistency between PostgreSQL and Supabase Storage.

An orphaned image is an image file stored in Supabase Storage that no longer has a corresponding reference in the `post_images` database table.

### Recovery Features

- Orphaned image detection.
- Dry Run Mode.
- Minimum image age protection of 24 hours.
- Environment safety verification.
- Database reference verification.
- Reference rechecking before deletion.
- Paginated Storage scanning.
- Batch image cleanup.
- Recovery logging.
- Scheduled cleanup support.

### Dry Run Mode

To scan Storage without deleting any images:

```bash
php artisan posts:cleanup-images
```

Dry Run Mode reports:

- Total Storage images scanned.
- Valid images.
- Recent orphaned images.
- Eligible orphaned images.
- Images submitted for deletion.

Dry Run Mode is the default and does not delete any files.

### Delete Mode

To remove eligible orphaned images:

```bash
php artisan posts:cleanup-images --delete
```

Only eligible orphaned images that meet the minimum age requirement and pass the safety checks are targeted for deletion.

Always execute Dry Run Mode and review the results before using Delete Mode.

Coordinate with the team before manually executing Delete Mode against the shared Supabase Storage bucket.

### Automatic Scheduler

The recovery command can be scheduled to run every hour using Laravel Scheduler.

The scheduler is disabled by default during development and testing:

```env
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Automatic cleanup will be activated on a designated deployment server after deployment configuration and verification.

To enable the scheduler on the designated server:

```env
SUPABASE_CLEANUP_SCHEDULER_ENABLED=true
```

Verify the scheduler configuration:

```bash
php artisan config:clear
php artisan schedule:list
```

The deployment server must also be configured to invoke Laravel Scheduler every minute:

```bash
php artisan schedule:run
```

For Linux-based deployment environments, a cron job can be configured:

```cron
* * * * * cd /path/to/karsa && php artisan schedule:run >> /dev/null 2>&1
```

Only one designated scheduler host should perform automatic cleanup against the shared Storage bucket.

Scheduler execution results are appended to:

```text
storage/logs/post-image-cleanup.log
```

Automatic scheduled cleanup is not currently active during development.

Periodic execution, production environment compatibility, and log rotation must be verified during deployment.

## Automated Testing

Karsa uses PHPUnit and Laravel's testing utilities to verify application functionality.

### Testing Environment

Automated tests must use an isolated local PostgreSQL database instead of the shared Supabase development database.

The required testing database configuration is:

| Configuration | Value         |
| ------------- | ------------- |
| Connection    | pgsql         |
| Host          | 127.0.0.1     |
| Port          | 5432          |
| Database      | karsa_testing |

Install PostgreSQL locally and create a database named `karsa_testing` before running the automated tests.

Create a `.env.testing` file using the existing `.env.example` as a starting point.

For Windows (PowerShell):

```powershell
Copy-Item .env.example .env.testing
```

For macOS/Linux:

```bash
cp .env.example .env.testing
```

Skip this step if `.env.testing` already exists.

Update the following configuration in `.env.testing`:

```env
APP_ENV=testing
APP_KEY=

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=karsa_testing
DB_USERNAME=postgres
DB_PASSWORD="your-local-postgresql-password"
DB_SSLMODE=prefer

SESSION_DRIVER=array
CACHE_STORE=array
QUEUE_CONNECTION=sync

SUPABASE_URL=
SUPABASE_SECRET_KEY=
SUPABASE_STORAGE_BUCKET=post-images-testing
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Use your local PostgreSQL credentials, not the shared Supabase database credentials.

Generate a testing application key if one has not already been configured:

```bash
php artisan key:generate --env=testing
```

Clear the configuration cache:

```bash
php artisan config:clear
```

Verify the testing database connection:

```bash
php artisan db:show --env=testing
```

Confirm that the database is `karsa_testing` and the host is `127.0.0.1` before proceeding.

Run the migrations against the local testing database:

```bash
php artisan migrate --env=testing
```

Never execute testing migrations or automated tests against the shared Supabase database.

The testing environment includes additional database safety checks to prevent accidental use of the shared development database.

### HTTP Mocking

Automated Storage tests use Laravel HTTP mocking to simulate Supabase Storage operations.

This allows the application to test successful uploads, failed uploads, and cleanup operations without sending real requests to Supabase.

Real Supabase credentials are not required for these automated tests.

Database transactions are used in the Create Post test suites to roll back test data after each test.

### Run All Tests

```bash
php artisan test
```

### Run Individual Test Suites

**Backend Validation Tests**

```bash
php artisan test --filter=CreatePostValidationTest
```

**Backend Functional Tests**

```bash
php artisan test --filter=CreatePostFunctionalTest
```

**Failure Handling Tests**

```bash
php artisan test --filter=CreatePostFailureHandlingTest
```

**Automatic Recovery Tests**

```bash
php artisan test --filter=CleanupOrphanedPostImagesTest
```

**Environment Safety Guard Tests**

```bash
php artisan test --filter=PostImageCleanupGuardTest
```

### Create Post Testing Summary

| Test Suite                      | Passed | Total |
| ------------------------------- | ------ | ----- |
| Backend Validation              | 14     | 14    |
| Backend Functional              | 7      | 7     |
| Failure Handling                | 6      | 6     |
| Automatic Recovery              | 13     | 13    |
| Environment Safety Guard        | 11     | 11    |
| **Total**                       | **51** | **51**|

All 51 planned Create Post automated tests passed during feature development.

Additional manual regression testing was performed using the Laravel application, shared Supabase PostgreSQL database, and Supabase Storage.

These results represent the completed feature development tests and do not guarantee that the application is free from all possible defects.

## Database Documentation

The database schema and Entity Relationship Diagram (ERD) are available in the documentation directory.

- [Database ERD](docs/database/erd.svg)
- [Mermaid ERD Source](docs/database/erd.mmd)

## Technical Documentation

Additional feature documentation is available in the following directory:

- [Create Post Documentation](docs/features/create-post.md)

## Development Workflow

Karsa uses a branch-based Git workflow to support collaboration between team members.

| Branch       | Purpose                                  |
| ------------ | ---------------------------------------- |
| main         | Stable project version                   |
| develop      | Development and feature integration      |
| feature/*    | Individual feature development           |
| setup/*      | Project setup and configuration          |

### Create a New Feature Branch

Make sure your working directory is clean before switching branches.

```bash
git checkout develop
git pull origin develop
git checkout -b feature/your-feature-name
```

### Commit Changes

Review your changes before staging and committing:

```bash
git status
git diff
```

Stage only the files related to your feature.

Commit your changes using a descriptive commit message:

```bash
git commit -m "feat: implement your feature"
```

### Push Feature Branch

```bash
git push -u origin feature/your-feature-name
```

Create a Pull Request from your feature branch into `develop`.

Changes should be reviewed by the team before merging.

Avoid committing directly to `main` or `develop`.

## Security Guidelines

All team members must follow these guidelines:

- Never commit `.env` or `.env.testing` files.
- Never expose database passwords or Supabase secret keys.
- Never include backend secret keys in frontend JavaScript.
- Use `.env.example` for environment configuration templates.
- Use private communication channels when sharing credentials.
- Keep Supabase Storage access restricted to authorized backend operations.
- Do not run destructive database commands against the shared database.
- Use the isolated local testing database for automated tests.
- Review Dry Run results before executing image cleanup in Delete Mode.
- Keep automatic cleanup disabled during regular local development.
- Report accidentally exposed credentials immediately so they can be rotated.

## Project Status

**Currently Under Development**

Karsa is an ongoing project. New features and improvements are being developed as part of its development process.

The Create Post feature, image upload integration, and orphaned image recovery system have completed their planned development testing.

Additional forum functionality, dynamic post retrieval, post interactions, and collaboration features are planned for future development.

## Project Vision

To create a collaborative academic environment where students can learn from one another, share knowledge, and grow together.

---

**Karsa** | Learn Together, Grow Together.
