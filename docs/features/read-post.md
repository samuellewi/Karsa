# Read Post & Dynamic Home Feed

## 1. Overview

The Read Post feature enables users to browse general posts
published by the KARSA community through a dynamic Home Feed.

The feed is accessible to both guests and authenticated users.

## 2. Implemented Features

- Dynamic Home Feed using PostgreSQL data.
- General post filtering, excluding all forum posts.
- Post author information and publication time.
- Post title, category, content, and tags.
- Private Supabase Storage image retrieval.
- Batch signed URL generation.
- Dynamic image layouts supporting up to five images.
- Image loading failure handling.
- Expandable post content with Read more and Show less.
- Comment count and vote score display.
- Bookmark status display for authenticated users.
- Newest-to-oldest sorting with ID-based tie-breaking.
- Pagination with 10 posts per page.
- Empty state when no posts are available.
- Post publication success notification.

## 3. Technical Architecture

### Backend

- Controller: PostReadController
- Model: Post
- Storage Service: SupabaseStorageService
- Database: Supabase PostgreSQL
- Storage: Supabase private bucket

### Frontend

- Laravel Blade
- Tailwind CSS
- Vanilla JavaScript
- Vite

## 4. Application Flow

1. A user accesses the Home page.
2. PostReadController retrieves general posts.
3. Related users, tags, and images are eager loaded.
4. Comment counts and vote scores are retrieved.
5. Bookmark status is retrieved for authenticated users.
6. Posts are sorted and paginated.
7. Image paths from the current page are collected.
8. Signed image URLs are generated in a single batch.
9. Post data is passed to the Home Blade view.
10. The reusable post-card component renders each post.
11. JavaScript handles expandable content and image failures.

## 5. Route

| Method | URI | Route Name | Controller               |
| ------ | --- | ---------- | ------------------------ |
| GET    | /   | home       | PostReadController@index |

The Home route is accessible without authentication.

## 6. File Structure

- app/Http/Controllers/PostReadController.php
- app/Services/SupabaseStorageService.php
- resources/views/page/home.blade.php
- resources/views/components/post-card.blade.php
- resources/js/post-content.js
- resources/js/post-images.js
- resources/js/app.js
- routes/modules/read-post.php
- routes/web.php
- tests/Feature/ReadPostFunctionalTest.php

## 7. Image Retrieval

Post images are stored in a private Supabase Storage bucket.

The database stores image paths rather than permanent
public image URLs.

The storage service generates temporary signed URLs
for images belonging to posts on the current page.

Signed URLs expire after 3,600 seconds by default.

If signed URL generation fails, the affected images
are omitted while the post content remains accessible.

If an image fails to load in the browser, an
"Image unavailable" placeholder is displayed.

Storage credentials remain on the server and are
not exposed to the frontend.

## 8. Database Integration

The feature uses existing database tables:

- users
- posts
- post_images
- tags
- post_tag
- comments
- post_votes
- bookmarks

No additional database migrations are required
for the Read Post feature.

## 9. Testing and Verification

### Automated Testing

The ReadPostFunctionalTest suite covers:

1. Home Feed accessibility.
2. General post filtering.
3. Post sorting and timestamp tie-breaking.
4. Pagination.
5. Empty state rendering.

### Test Results

| Test Suite                   | Passed |
| ---------------------------- | ------ |
| Cleanup Orphaned Post Images | 13     |
| Create Post Failure Handling | 6      |
| Create Post Functional       | 7      |
| Create Post Validation       | 14     |
| Post Image Cleanup Guard     | 11     |
| Read Post Functional         | 5      |
| Example Tests                | 2      |
| Total                        | 58     |

- Passed: 58
- Failed: 0
- Assertions: 311
- Execution duration: 15.87 seconds

Automated tests were executed using the local
karsa_testing PostgreSQL database.

### Manual Verification

- Guest and authenticated access.
- Dynamic post rendering.
- Image layouts containing one to five images.
- Signed URL retrieval.
- Image loading failure handling.
- Expandable post content.
- Pagination navigation.
- Empty state rendering.
- Post publication success notification.

## 10. Current Limitations

- The Home Feed displays general posts only.
- Post content expands directly within the feed.
- A dedicated Post Detail page is not implemented.
- Voting, commenting, sharing, and bookmarking
  interactions are not implemented in this feature.
- Trending Topics and Top Forums remain static.
- Author profile images currently use a default avatar.
- The interface is primarily optimized for desktop
  and laptop screens.

## 11. Future Improvements

- Interactive voting and commenting.
- Bookmark functionality.
- Post sharing.
- Post editing and deletion.
- Dynamic Trending Topics and Top Forums.
- Mobile and tablet responsiveness.
- Advanced security and performance verification.
- Automated signed URL and image retrieval testing.
- Additional pagination edge case testing.

## 12. Development Status

Core Read Post implementation: Completed.

Essential functional testing: Passed.

Full available automated regression suite: Passed.

Advanced security and performance testing: Deferred.
