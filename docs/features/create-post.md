# Create Post Documentation

## 1. Overview

The Create Post feature allows authenticated KARSA users to publish questions, discussions, knowledge, and collaboration opportunities.

Users can create posts containing text, categories, tags, and optional image attachments.

The feature integrates Laravel, PostgreSQL, and Supabase Storage to manage post data and image files.

### Feature Status

- Post creation: Implemented
- Tag management: Implemented
- Image upload: Implemented
- Backend validation: Implemented
- Failure handling: Implemented
- Orphaned image recovery: Implemented
- Scheduler integration: Implemented, disabled by default
- Dynamic Home feed: Not yet implemented
- Post image display: Not yet implemented

## 2. Feature Requirements

| Field          | Requirement                         |
| -------------- | ----------------------------------- |
| Title          | Required, maximum 255 characters    |
| Category       | Required, valid category            |
| Content        | Required, maximum 10,000 characters |
| Tags           | Optional, maximum 7 unique tags     |
| Tag length     | Maximum 50 characters               |
| Images         | Optional, maximum 5 attachments     |
| Image size     | Maximum 2 MiB per attachment        |
| Image format   | JPG, JPEG, PNG, WebP                |
| Authentication | Required                            |

### Supported Categories

- question
- discussion
- sharing
- collaboration

## 3. Feature Architecture

The Create Post feature follows Laravel's MVC architecture with a dedicated Storage service.

### Main Files

| File                                                 | Responsibility                                  |
| ---------------------------------------------------- | ----------------------------------------------- |
| `app/Http/Controllers/PostController.php`            | Post creation, validation, and failure handling |
| `app/Services/SupabaseStorageService.php`            | Storage API operations                          |
| `app/Services/PostImageCleanupGuard.php`             | Recovery environment safety checks              |
| `app/Console/Commands/CleanupOrphanedPostImages.php` | Orphaned image recovery                         |
| `resources/views/page/create-post.blade.php`         | Create Post interface                           |
| `routes/modules/create-post.php`                     | Create Post routes                              |
| `routes/web.php`                                     | Modular route registration                      |
| `routes/console.php`                                 | Scheduled recovery configuration                |
| `config/services.php`                                | Supabase service configuration                  |

### Application Flow

```mermaid
flowchart TD
    A[Authenticated User] --> B[Create Post Form]
    B --> C[Client-side Validation]
    C --> D[PostController]
    D --> E[Server-side Validation]
    E --> F{Valid Request?}
    F -->|No| G[Return Validation Errors]
    F -->|Yes| H[Upload Optional Images]
    H --> I[Database Transaction]
    I --> J[Create Post]
    J --> K[Create or Reuse Tags]
    K --> L[Save Image References]
    L --> M[Commit Transaction]
    M --> N[Redirect to Home]
    H -. Upload Failure .-> O[Failure Handling]
    I -. Database Failure .-> O
    O --> P[Attempt Image Cleanup]
    P --> Q[Return Publish Error]
```

## 4. Routing

Create Post routes are defined in:

`routes/modules/create-post.php`

| Method | URI          | Route Name  | Controller            |
| ------ | ------------ | ----------- | --------------------- |
| GET    | /create-post | post.create | PostController@create |
| POST   | /create-post | post.store  | PostController@store  |

Both routes require authentication.

The main `routes/web.php` file loads route modules from the `routes/modules` directory.

This approach allows feature-specific routes to be maintained separately.

To verify the registered routes:

```bash
php artisan route:list --path=create-post
```

## 5. Database Structure

The Create Post feature uses the following tables:

### posts

Stores the main post information.

- id
- user_id
- forum_id
- title
- category
- content
- created_at
- updated_at

General posts use a null `forum_id`.

Post ownership is determined by the authenticated user.

### tags

Stores reusable post tags.

- id
- name
- created_at
- updated_at

Tag names are unique.

### post_tag

Connects posts and tags through a many-to-many relationship.

- post_id
- tag_id

The combination of `post_id` and `tag_id` is unique.

### post_images

Stores references to image files in Supabase Storage.

- id
- post_id
- image_path
- created_at
- updated_at

Image binary data is not stored in PostgreSQL.

### Database Relationships

```mermaid
erDiagram
    USERS ||--o{ POSTS : creates
    FORUMS o|--o{ POSTS : contains
    POSTS ||--o{ POST_IMAGES : contains
    POSTS ||--o{ POST_TAG : has
    TAGS ||--o{ POST_TAG : belongs_to
```

For the complete project database structure, see:

- [Database ERD](../database/erd.svg)
- [Mermaid ERD Source](../database/erd.mmd)

## 6. Tag Management

Tags are optional and limited to seven unique tags per post.

The backend normalizes tag names before validation and persistence.

Normalization includes:

- Removing leading hashtag symbols.
- Removing unnecessary surrounding whitespace.
- Converting tag names to lowercase.

Examples:

| User Input      | Stored Tag      |
| --------------- | --------------- |
| Laravel         | laravel         |
| #PHP            | php             |
| Web Development | web development |
| SUPABASE        | supabase        |

Existing tags are reused instead of creating duplicate records.

Post and tag relationships are stored in the `post_tag` table.

Tag insertion and association are performed within the database transaction.

## 7. Supabase Storage

Post image attachments are stored in a private Supabase Storage bucket.

### Bucket Configuration

| Setting            | Value                             |
| ------------------ | --------------------------------- |
| Bucket name        | post-images                       |
| Public bucket      | Disabled                          |
| File size limit    | 2 MiB                             |
| Allowed MIME types | image/jpeg, image/png, image/webp |
| Versioning         | Disabled                          |
| Storage access     | Laravel backend                   |

The existing shared bucket should be used by all team members.

Do not create additional production or development buckets without coordinating with the team.

### Environment Configuration

Add the following variables to the local `.env` file:

```env
SUPABASE_URL=https://your-project-ref.supabase.co
SUPABASE_SECRET_KEY=your-supabase-secret-key
SUPABASE_STORAGE_BUCKET=post-images
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Obtain the actual credentials privately from the team.

The Supabase secret key must never be exposed to frontend JavaScript, public repositories, or client-side environment variables.

The backend secret key has elevated privileges and must be protected accordingly.

Clear the configuration cache after updating environment variables:

```bash
php artisan config:clear
```

### Storage File Structure

Images are stored using UUID-based filenames.

Example:

```text
post-images/
    posts/
        550e8400-e29b-41d4-a716-446655440000.jpg
        550e8400-e29b-41d4-a716-446655440001.png
        550e8400-e29b-41d4-a716-446655440002.webp
```

The database stores relative image paths:

```text
posts/550e8400-e29b-41d4-a716-446655440000.jpg
```

UUID-based filenames reduce filename collision risks.

Existing objects are not intentionally overwritten during upload.

### Storage Service Methods

| Method              | Responsibility                                       |
| ------------------- | ---------------------------------------------------- |
| generateImagePath() | Generate a UUID-based image path                     |
| uploadImage()       | Upload an image to Supabase Storage                  |
| deleteImages()      | Request deletion of specified image paths            |
| listPostImages()    | Retrieve managed post images and creation timestamps |

Storage operations are performed through Laravel's HTTP Client.

## 8. PHP Configuration

The application supports multiple image uploads and requires sufficient PHP upload capacity.

Locate the active PHP configuration file:

```bash
php --ini
```

Recommended local development settings:

```ini
upload_max_filesize = 3M
post_max_size = 16M
max_file_uploads = 20
max_execution_time = 180
```

The application still enforces its own maximum of five images and 2 MiB per image.

The larger PHP limits allow Laravel to process multipart requests and return application-level validation errors.

The execution time setting accommodates remote database and Storage operations during local development.

It does not replace proper performance optimization or production timeout configuration.

### Required PHP Extensions

- pdo_pgsql
- pgsql
- intl
- mbstring
- fileinfo
- gd
- curl
- openssl

The GD extension is required by automated tests that generate dummy images.

Verify installed extensions:

```bash
php -m
```

Verify GD support:

```bash
php --ri gd
```

Restart the Laravel development server after modifying `php.ini`.

## 9. Backend Validation

Backend validation is required even when frontend validation is available.

The backend validates:

- Required title.
- Maximum title length.
- Required and supported category.
- Required content.
- Maximum content length.
- Maximum number of tags.
- Maximum tag length.
- Duplicate tags.
- Maximum number of images.
- Maximum image size.
- Supported image MIME types.
- Image file validity.
- User authentication.

The authenticated user's ID is used when creating a post.

A user ID supplied through the request is not trusted for determining ownership.

## 10. Database Transactions

Database transactions are used to maintain consistency between:

- Post records.
- Tag records.
- Post and tag associations.
- Post image references.

If a database operation fails, incomplete database changes are rolled back.

Supabase Storage operations are external HTTP requests and are not included in PostgreSQL transactions.

Therefore, separate image cleanup and recovery mechanisms are required.

## 11. Failure Handling

The Create Post feature includes immediate failure handling.

If image upload or database persistence fails, the application attempts to:

1. Stop the publishing process.
2. Roll back incomplete database changes.
3. Identify image paths associated with the failed submission.
4. Check database references when applicable.
5. Request deletion of unreferenced attempted images.
6. Record relevant error information.
7. Return a publish error to the user.

Immediate cleanup is a best-effort operation.

Unexpected process termination, network failures, execution timeouts, or Storage API errors may prevent immediate cleanup from completing.

The orphaned image recovery system provides an additional recovery mechanism.

## 12. Automatic Image Recovery

An orphaned image is a file in the managed Supabase Storage directory that has no corresponding reference in the `post_images` table.

Orphaned images may occur when:

- An upload partially succeeds.
- A database transaction fails.
- Immediate cleanup fails.
- The application process terminates unexpectedly.

### Recovery Architecture

```mermaid
flowchart TD
    A[Recovery Command] --> B[Environment Safety Check]
    B --> C{Safe Environment?}
    C -->|No| D[Stop Recovery]
    C -->|Yes| E[List Managed Storage Images]
    E --> F[Check Database References]
    F --> G{Referenced Image?}
    G -->|Yes| H[Preserve Image]
    G -->|No| I{At Least 24 Hours Old?}
    I -->|No| J[Preserve Recent Image]
    I -->|Yes| K[Eligible Orphaned Image]
    K --> L{Delete Mode Enabled?}
    L -->|No| M[Report Only]
    L -->|Yes| N[Recheck Safety and References]
    N --> O[Delete Eligible Unreferenced Images]
    O --> P[Record Recovery Results]
```

### Recovery Safety Mechanisms

- Dry Run Mode by default.
- Explicit Delete Mode.
- Minimum image age of 24 hours.
- Environment configuration validation.
- Database connection validation.
- Storage project and bucket validation.
- Managed UUID-based image path filtering.
- Database reference verification.
- Reference rechecking before deletion.
- Paginated Storage listing.
- Batch deletion requests.
- Error and recovery logging.

### Environment Safety Guard

The `PostImageCleanupGuard` service validates the configured environment before recovery operations are performed.

Supported environments include:

| Environment | Database                    | Storage Bucket      |
| ----------- | --------------------------- | ------------------- |
| local       | Shared KARSA PostgreSQL     | post-images         |
| production  | Configured KARSA PostgreSQL | post-images         |
| testing     | Local karsa_testing         | post-images-testing |

The guard checks the expected database connection configuration and Storage project.

Testing and shared development Storage configurations must not be mixed.

The guard currently uses project-specific configuration checks.

If the Supabase project, database host, or deployment architecture changes, the guard must be reviewed and updated before recovery is enabled.

### Dry Run Mode

Run the following command to inspect orphaned images without deleting files:

```bash
php artisan posts:cleanup-images
```

Example output:

```text
KARSA - Orphaned Post Image Recovery
Mode: DRY RUN
Minimum image age: 24 hours

Environment safety check passed.
Storage scan completed.

Storage images scanned: 16
Valid images: 16
Recent orphaned images: 0
Eligible orphaned images: 0
Images submitted for deletion: 0

Dry run completed. No images were deleted.
```

The actual image counts depend on the current Storage contents.

### Delete Mode

To request deletion of eligible orphaned images:

```bash
php artisan posts:cleanup-images --delete
```

Always execute Dry Run Mode first and review its results.

Coordinate with the team before running Delete Mode against shared Storage.

Recent images and referenced images must be preserved.

The minimum age requirement reduces the risk of deleting images associated with ongoing post submissions.

Reference checks and Storage deletion are separate operations and are not atomic.

## 13. Task Scheduler

The recovery command is integrated with Laravel Scheduler.

### Scheduler Configuration

| Setting                | Value             |
| ---------------------- | ----------------- |
| Frequency              | Hourly            |
| Execution mode         | Delete            |
| Minimum image age      | 24 hours          |
| Overlapping protection | Enabled           |
| Lock expiration        | 60 minutes        |
| Allowed environments   | local, production |
| Enabled by default     | No                |

The scheduler configuration is defined in `routes/console.php`.

The scheduler is controlled by:

```env
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Keep this setting disabled during regular development and testing.

### Deployment Configuration

The team has decided to activate automatic cleanup during deployment.

Only one designated deployment server should execute scheduled recovery against the shared Storage bucket.

Before enabling automatic cleanup:

1. Verify the production database connection.
2. Verify the Supabase Storage configuration.
3. Review the environment safety guard.
4. Run the recovery command in Dry Run Mode.
5. Verify the scheduler host and cache configuration.
6. Configure scheduler execution and log rotation.
7. Obtain team approval.

Enable the scheduler on the designated server:

```env
SUPABASE_CLEANUP_SCHEDULER_ENABLED=true
```

Clear the configuration cache:

```bash
php artisan config:clear
```

Verify scheduled tasks:

```bash
php artisan schedule:list
```

For Linux-based deployment environments, Laravel Scheduler can be invoked every minute using cron:

```cron
* * * * * cd /path/to/karsa && php artisan schedule:run >> /dev/null 2>&1
```

The recovery task itself is scheduled to run hourly.

### Scheduler Logging

Scheduled command output is appended to:

```text
storage/logs/post-image-cleanup.log
```

Application errors and recovery information may also be recorded in Laravel's configured application logs.

### Current Scheduler Status

Scheduler registration, manual scheduled execution in Dry Run Mode, and scheduler logging have been tested successfully.

Automatic hourly execution remains disabled until deployment.

Production scheduling, cross-host locking, periodic execution, and log rotation have not yet been verified.

## 14. Automated Testing

The Create Post feature includes automated validation, functional, failure handling, recovery, and environment safety tests.

### Testing Database

Automated tests must use an isolated local PostgreSQL database.

| Setting    | Value         |
| ---------- | ------------- |
| Connection | pgsql         |
| Host       | 127.0.0.1     |
| Port       | 5432          |
| Database   | karsa_testing |

Create the local PostgreSQL database before running tests.

Create and configure `.env.testing` using the instructions in the main README.

Never run automated tests against the shared Supabase database.

### Testing Protection

The test environment includes:

- Local database configuration checks.
- Database transactions and rollback.
- HTTP mocking.
- Prevention of unexpected external HTTP requests.
- Dummy Storage credentials.
- Separate testing Storage configuration.

Real Supabase credentials are not required for the automated test suites.

The temporary Storage bucket used during isolated integration testing was removed after testing was completed.

### Test Files

| Test File                         | Test Count |
| --------------------------------- | ---------- |
| CreatePostValidationTest.php      | 14         |
| CreatePostFunctionalTest.php      | 7          |
| CreatePostFailureHandlingTest.php | 6          |
| CleanupOrphanedPostImagesTest.php | 13         |
| PostImageCleanupGuardTest.php     | 11         |
| Total                             | 51         |

### Backend Validation Tests

The validation suite covers:

- Required title.
- Maximum title length.
- Required category.
- Invalid category.
- Required content.
- Maximum content length.
- Maximum number of tags.
- Maximum tag length.
- Duplicate tags.
- Maximum number of images.
- Maximum image size.
- Unsupported image format.
- Fake image extension.
- Unauthenticated post submission.

### Backend Functional Tests

The functional suite covers:

- Post creation without images and tags.
- Post creation with tags only.
- Existing tag reuse.
- Single image upload.
- Five images and seven tags.
- Authenticated user ownership.
- Successful redirect and session flash message.

### Failure Handling Tests

The failure handling suite covers:

- First image upload failure.
- Partial image upload failure.
- Database transaction failure.
- Immediate image cleanup requests.
- Storage cleanup failure.
- Preservation of unrelated referenced images.

### Recovery Tests

The recovery suite covers:

- Valid image protection.
- Recent orphaned image protection.
- Eligible orphaned image detection.
- Dry Run Mode.
- Delete Mode.
- Storage listing failure.
- Storage deletion failure.
- Unmanaged file protection.
- Storage pagination.
- Database reference rechecking.
- Database failure handling.
- Minimum age boundary.
- Invalid Storage response handling.

### Environment Safety Guard Tests

The safety guard suite verifies that recovery operations are blocked when database, Storage, credentials, or environment configurations are unsafe.

### Running Automated Tests

Run all project tests:

```bash
php artisan test
```

Run individual test suites:

```bash
php artisan test --filter=CreatePostValidationTest
```

```bash
php artisan test --filter=CreatePostFunctionalTest
```

```bash
php artisan test --filter=CreatePostFailureHandlingTest
```

```bash
php artisan test --filter=CleanupOrphanedPostImagesTest
```

```bash
php artisan test --filter=PostImageCleanupGuardTest
```

### Testing Results

| Test Suite               | Passed | Failed |
| ------------------------ | ------ | ------ |
| Backend Validation       | 14     | 0      |
| Backend Functional       | 7      | 0      |
| Failure Handling         | 6      | 0      |
| Automatic Recovery       | 13     | 0      |
| Environment Safety Guard | 11     | 0      |
| Total                    | 51     | 0      |

All 51 planned Create Post automated tests passed during feature development.

These tests verify the implemented scenarios but do not guarantee the absence of all possible defects.

## 15. Manual Regression Testing

Manual regression testing was performed using the Laravel application, shared PostgreSQL database, and Supabase Storage.

### Test Case 1: Basic Post

| Field                | Result     |
| -------------------- | ---------- |
| Post ID              | 9          |
| Title                | test-post  |
| Category             | discussion |
| Images               | 0          |
| Tags                 | 0          |
| Database persistence | Passed     |
| Redirect to Home     | Passed     |

### Test Case 2: Full Post

| Field                | Result                         |
| -------------------- | ------------------------------ |
| Post ID              | 10                             |
| Title                | test-post pakai gambar dan tag |
| Category             | sharing                        |
| Images               | 5                              |
| Tags                 | 7                              |
| Database persistence | Passed                         |
| Redirect to Home     | Passed                         |

### Final Storage Verification

| Metric                        | Result |
| ----------------------------- | ------ |
| Storage images scanned        | 16     |
| Valid images                  | 16     |
| Recent orphaned images        | 0      |
| Eligible orphaned images      | 0      |
| Missing image references      | 0      |
| Images submitted for deletion | 0      |

These results represent the development environment at the time of final regression testing.

Future image counts and post IDs may differ.

## 16. Database Verification Queries

The following queries are read-only and can be executed using Supabase SQL Editor.

### Verify Latest Posts

```sql
SELECT
    p.id,
    p.user_id,
    p.title,
    p.category,
    p.created_at,
    COUNT(DISTINCT pi.id) AS total_images,
    COUNT(DISTINCT pt.tag_id) AS total_tags
FROM public.posts p
LEFT JOIN public.post_images pi
    ON pi.post_id = p.id
LEFT JOIN public.post_tag pt
    ON pt.post_id = p.id
GROUP BY
    p.id,
    p.user_id,
    p.title,
    p.category,
    p.created_at
ORDER BY p.id DESC
LIMIT 10;
```

### Verify Missing Images

```sql
SELECT
    pi.id,
    pi.post_id,
    pi.image_path
FROM public.post_images pi
LEFT JOIN storage.objects so
    ON so.name = pi.image_path
    AND so.bucket_id = 'post-images'
WHERE so.id IS NULL;
```

An empty result indicates that no missing Storage object references were detected by the query.

### Verify Orphaned Images

```sql
SELECT
    so.name,
    so.created_at
FROM storage.objects so
LEFT JOIN public.post_images pi
    ON pi.image_path = so.name
WHERE so.bucket_id = 'post-images'
    AND so.name LIKE 'posts/%'
    AND pi.id IS NULL;
```

An empty result indicates that no unreferenced Storage objects were detected within the queried directory.

Do not delete Storage objects directly through SQL.

Use the Supabase Storage API or the implemented recovery command.

## 17. Troubleshooting

### Image Upload Fails

Check:

- Supabase URL.
- Backend secret key.
- Storage bucket name.
- Allowed MIME types.
- File size.
- PHP upload configuration.
- Network connectivity.
- Laravel application logs.

Clear the configuration cache after changing environment variables:

```bash
php artisan config:clear
```

### Maximum Execution Time Exceeded

Verify the active PHP configuration:

```bash
php --ini
```

Review `max_execution_time` and restart the development server if necessary.

Remote database and Storage operations may increase request duration.

Avoid repeatedly submitting the same post before verifying whether the previous request succeeded.

Run the recovery command in Dry Run Mode to inspect possible orphaned images:

```bash
php artisan posts:cleanup-images
```

### GD Extension Missing

Open the active `php.ini` file and enable:

```ini
extension=gd
```

Verify the extension:

```bash
php --ri gd
```

### Recovery Blocked by Environment Safety Guard

Check:

- Application environment.
- Database connection driver.
- Database host and port.
- Database name.
- Database username where applicable.
- Supabase project URL.
- Storage bucket name.
- Storage credentials.
- Database URL overrides.

Do not bypass the safety guard to force recovery execution.

### No Scheduled Tasks Defined

This is expected when:

```env
SUPABASE_CLEANUP_SCHEDULER_ENABLED=false
```

Automatic cleanup is intentionally disabled during development.

### Published Post Does Not Appear on Home

This is currently expected behavior.

The Home feed still uses static data.

Newly created posts are stored in PostgreSQL, but dynamic post retrieval and image display have not yet been implemented.

Verify the saved post using Supabase Table Editor or the read-only SQL queries provided in this document.

## 18. Security Considerations

- Never commit `.env` or `.env.testing`.
- Never expose Supabase secret keys.
- Never expose database credentials.
- Keep the Storage bucket private.
- Validate all user input on the backend.
- Determine post ownership from the authenticated user.
- Use an isolated database for automated testing.
- Do not run destructive database commands against shared environments.
- Review Dry Run results before executing Delete Mode.
- Keep scheduled cleanup disabled until deployment.
- Do not bypass environment safety checks.
- Rotate accidentally exposed credentials immediately.

Additional production security hardening, access control, and database privilege reviews remain necessary before public deployment.

## 19. Known Limitations

The following limitations remain:

- Dynamic Home feed is not implemented.
- Post image retrieval and display are not implemented.
- Authorized signed image URL delivery is not implemented.
- Post detail pages are not implemented.
- Post editing and deletion are not implemented.
- Forum-specific post creation is not implemented.
- The success flash message is stored in the session but is not yet displayed on Home.
- Immediate image cleanup is a best-effort operation.
- Database reference checks and Storage deletion are not atomic.
- Recovery scheduler execution is disabled until deployment.
- Production log rotation is not configured.
- Remote database and Storage latency may affect submission performance.

## 20. Future Development

Recommended next development stages:

1. Dynamic Home feed and Read Post functionality.
2. Authorized post image retrieval and display.
3. Post detail pages.
4. Post editing.
5. Post deletion and associated Storage cleanup.
6. Forum-specific post creation.
7. Comments and replies.
8. Post voting and bookmarks.
9. Production deployment and security hardening.

## 21. Conclusion

The Create Post feature provides the foundation for user-generated discussions within KARSA.

Post creation, tag management, image uploads, backend validation, failure handling, and orphaned image recovery have been implemented and tested.

The next development stage will focus on retrieving and displaying published posts to users.

---

KARSA | Learn Together, Grow Together.
