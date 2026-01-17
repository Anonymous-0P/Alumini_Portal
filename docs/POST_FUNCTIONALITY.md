# Post Functionality Documentation

## Alumni Portal - Post Management System

**Version:** 1.1  
**Last Updated:** November 28, 2025

---

## Table of Contents

1. [Overview](#overview)
2. [Features](#features)
3. [User Roles & Permissions](#user-roles--permissions)
4. [Workflow](#workflow)
5. [Database Schema](#database-schema)
6. [Routes](#routes)
7. [Controllers](#controllers)
8. [Views](#views)
9. [Notifications](#notifications)
10. [API Endpoints](#api-endpoints)

---

## Overview

The Post functionality allows alumni members and administrators to share updates, announcements, and content with the alumni community. Posts go through an approval workflow to ensure content quality and appropriateness.

### Key Concepts

- **Posts** are content items created by users
- **Approval Workflow** ensures all alumni posts are reviewed before publication
- **Super Admin posts** are auto-approved and published immediately
- **Notifications** keep users informed about post status changes

---

## Features

### For Alumni Users
- ✅ Create posts with title, content, and images
- ✅ View all approved posts from the community
- ✅ View their own posts (pending, approved, rejected)
- ✅ See rejection reasons for rejected posts
- ✅ Delete their own posts
- ✅ Receive notifications on post approval/rejection
- ✅ Like and unlike posts
- ✅ Comment on posts
- ✅ Reply to comments
- ✅ Delete own comments

### For Super Admins
- ✅ Create posts (auto-approved)
- ✅ Delete any comment
- ✅ View all posts in the management panel
- ✅ Approve pending posts
- ✅ Reject posts with reason
- ✅ Export posts to CSV
- ✅ Filter and search posts
- ✅ View post statistics

---

## User Roles & Permissions

| Permission | Alumni | Super Admin |
|------------|--------|-------------|
| Create Post | ✅ | ✅ |
| View All Approved Posts | ✅ | ✅ |
| View Own Posts (all statuses) | ✅ | ✅ |
| Delete Own Posts | ✅ | ✅ |
| Delete Any Post | ❌ | ✅ |
| Approve Posts | ❌ | ✅ |
| Reject Posts | ❌ | ✅ |
| View Post Management Panel | ❌ | ✅ |
| Export Posts | ❌ | ✅ |
| Auto-Approve on Creation | ❌ | ✅ |

---

## Workflow

### Alumni Post Creation Flow

```
┌─────────────────┐
│  Alumni Creates │
│      Post       │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  Status: PENDING│
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ Super Admins    │
│   Notified      │
└────────┬────────┘
         │
    ┌────┴────┐
    │         │
    ▼         ▼
┌────────┐ ┌────────┐
│APPROVED│ │REJECTED│
└────┬───┘ └────┬───┘
     │          │
     ▼          ▼
┌────────┐ ┌────────────┐
│Published│ │Reason Shown│
│to All   │ │to Creator  │
└─────────┘ └────────────┘
```

### Super Admin Post Creation Flow

```
┌─────────────────┐
│ Super Admin     │
│ Creates Post    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│Status: APPROVED │
│  (Auto)         │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ Published       │
│ Immediately     │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ All Alumni      │
│ Notified        │
└─────────────────┘
```

### Post Status Lifecycle

| Status | Description |
|--------|-------------|
| `pending` | Awaiting admin review |
| `approved` | Published and visible to all |
| `rejected` | Not published, reason provided |

---

## Database Schema

### Posts Table

```sql
CREATE TABLE posts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    institution_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255) NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by BIGINT UNSIGNED NULL,
    approved_at TIMESTAMP NULL,
    rejected_reason TEXT NULL,
    rejected_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (institution_id) REFERENCES institutions(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    
    INDEX idx_institution_status (institution_id, status),
    INDEX idx_user_status (user_id, status),
    INDEX idx_created_at (created_at)
);
```

### Column Descriptions

| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `institution_id` | BIGINT | FK to institutions table |
| `user_id` | BIGINT | Creator's user ID |
| `title` | VARCHAR(255) | Optional post title |
| `content` | TEXT | Post content (10-5000 chars) |
| `image_path` | VARCHAR(255) | Path to uploaded image |
| `status` | ENUM | pending/approved/rejected |
| `approved_by` | BIGINT | Admin who approved/rejected |
| `approved_at` | TIMESTAMP | When post was approved |
| `rejected_reason` | TEXT | Reason for rejection |
| `rejected_at` | TIMESTAMP | When post was rejected |

---

## Routes

### Public Post Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/posts` | `posts.index` | List all approved posts |
| GET | `/posts/my-posts` | `posts.my-posts` | User's own posts (all statuses) |
| GET | `/posts/create` | `posts.create` | Create post form |
| POST | `/posts` | `posts.store` | Store new post |
| GET | `/posts/{post}` | `posts.show` | View single post |
| DELETE | `/posts/{post}` | `posts.destroy` | Delete post |

### Admin Post Management Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/admin/posts` | `admin.posts.index` | Post management panel |
| GET | `/admin/posts/export` | `admin.posts.export` | Export posts to CSV |
| POST | `/admin/posts/{post}/approve` | `admin.posts.approve` | Approve post |
| POST | `/admin/posts/{post}/reject` | `admin.posts.reject` | Reject post |
| GET | `/admin/posts/{post}` | `admin.posts.show` | Get post details (AJAX) |

### API Routes (Simplified)

| Method | URI | Description |
|--------|-----|-------------|
| POST | `/api/posts/{post}/approve` | Approve post (AJAX) |
| POST | `/api/posts/{post}/reject` | Reject post (AJAX) |

---

## Controllers

### PostController

**Location:** `app/Http/Controllers/PostController.php`

| Method | Description |
|--------|-------------|
| `index()` | Display all approved posts |
| `myPosts()` | Display user's own posts |
| `create()` | Show create post form |
| `store()` | Save new post |
| `show()` | Display single post |
| `destroy()` | Delete post |

### PostManagementController

**Location:** `app/Http/Controllers/Admin/PostManagementController.php`

| Method | Description |
|--------|-------------|
| `index()` | Admin post management dashboard |
| `show()` | Get post details (AJAX) |
| `approve()` | Approve a post |
| `reject()` | Reject a post with reason |
| `export()` | Export posts to CSV |

---

## Views

### Public Views

| View | Path | Description |
|------|------|-------------|
| Posts Index | `resources/views/posts/index.blade.php` | All approved posts feed |
| My Posts | `resources/views/posts/my-posts.blade.php` | User's posts by status |
| Create Post | `resources/views/posts/create.blade.php` | Post creation form |
| View Post | `resources/views/posts/show.blade.php` | Single post view |

### Admin Views

| View | Path | Description |
|------|------|-------------|
| Management | `resources/views/admin/posts/management.blade.php` | Admin dashboard |

---

## Notifications

### Notification Types

| Type | Recipient | Priority | Trigger |
|------|-----------|----------|---------|
| `post_pending_approval` | Super Admins | High | Alumni creates post |
| `post_approved` | Post Creator | Medium | Admin approves post |
| `post_rejected` | Post Creator | Medium | Admin rejects post |
| `post_shared` | All Alumni | Low | Post is approved |

### Notification Flow

```
Post Created (by Alumni)
    └── → Super Admins receive "New post pending approval"

Post Approved
    ├── → Creator receives "Your post has been approved"
    └── → All Alumni receive "New post shared by [Name]"

Post Rejected
    └── → Creator receives "Your post was rejected. Reason: [reason]"
```

---

## API Endpoints

### Approve Post

```http
POST /api/posts/{post_id}/approve
Content-Type: application/json
X-CSRF-TOKEN: {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Post approved successfully!"
}
```

### Reject Post

```http
POST /api/posts/{post_id}/reject
Content-Type: application/json
X-CSRF-TOKEN: {token}

{
    "reason": "Rejection reason (min 5 characters)"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Post rejected successfully!"
}
```

**Validation Error:**
```json
{
    "success": false,
    "message": "Rejection reason must be at least 5 characters."
}
```

---

## Validation Rules

### Post Creation

| Field | Rules |
|-------|-------|
| `title` | Optional, max 255 characters |
| `content` | Required, 10-5000 characters |
| `image` | Optional, JPEG/PNG/GIF/JPG, max 5MB |

### Post Rejection

| Field | Rules |
|-------|-------|
| `reason` | Required, min 5 characters |

---

## Image Upload

### Configuration

- **Storage:** `storage/app/public/posts/`
- **Max Size:** 5MB (5120 KB)
- **Allowed Types:** JPEG, PNG, JPG, GIF
- **Naming:** `{timestamp}_{unique_id}.{extension}`

### Access

Images are accessible via:
```
/storage/posts/{filename}
```

---

## Model

### Post Model

**Location:** `app/Models/Post.php`

### Relationships

```php
// Creator of the post
public function user(): BelongsTo

// Institution the post belongs to
public function institution(): BelongsTo

// Admin who approved/rejected
public function approvedBy(): BelongsTo
```

### Scopes

```php
// Filter by institution
scopeForInstitution($query, $institutionId)

// Filter by status
scopePending($query)
scopeApproved($query)
scopeRejected($query)

// Filter by user
scopeByUser($query, $userId)
```

### Helper Methods

```php
isPending(): bool
isApproved(): bool
isRejected(): bool
getStatusBadgeClass(): string
getStatusIcon(): string
```

---

## Security Considerations

1. **CSRF Protection** - All POST/PUT/DELETE requests require CSRF token
2. **Authorization** - Role-based access control for all actions
3. **Input Validation** - All inputs are validated before processing
4. **XSS Prevention** - Content is escaped when displayed
5. **File Upload Security** - MIME type and size validation

---

## Testing Checklist

### Alumni User Tests
- [ ] Can create post with text only
- [ ] Can create post with image
- [ ] Cannot create post without content
- [ ] Post goes to pending status
- [ ] Can view own pending posts
- [ ] Can view own approved posts
- [ ] Can view own rejected posts with reason
- [ ] Can delete own posts
- [ ] Receives notification on approval
- [ ] Receives notification on rejection

### Super Admin Tests
- [ ] Can create post (auto-approved)
- [ ] Can view all posts in management panel
- [ ] Can approve pending posts
- [ ] Can reject posts with reason
- [ ] Cannot reject without reason
- [ ] Can export posts to CSV
- [ ] Can filter posts by status
- [ ] Can search posts

---

## Troubleshooting

### Common Issues

1. **Post not showing after approval**
   - Clear cache: `php artisan cache:clear`
   - Check institution_id matches

2. **Image upload fails**
   - Check storage link: `php artisan storage:link`
   - Verify folder permissions
   - Check file size (max 5MB)

3. **Reject returning empty response**
   - Use `/api/posts/{id}/reject` endpoint
   - Check reason has at least 5 characters

4. **Notifications not appearing**
   - Verify notification table has correct columns
   - Check user_id is correct

---

## Files Reference

### Models
- `app/Models/Post.php`
- `app/Models/Notification.php`

### Controllers
- `app/Http/Controllers/PostController.php`
- `app/Http/Controllers/Admin/PostManagementController.php`

### Views
- `resources/views/posts/index.blade.php`
- `resources/views/posts/my-posts.blade.php`
- `resources/views/posts/create.blade.php`
- `resources/views/posts/show.blade.php`
- `resources/views/admin/posts/management.blade.php`

### Migrations
- `database/migrations/2025_11_27_000001_create_posts_table.php`
- `database/migrations/2025_11_27_add_reject_columns_to_posts.php`
- `database/migrations/2025_11_28_000001_create_post_likes_table.php`
- `database/migrations/2025_11_28_000002_create_post_comments_table.php`

### Routes
- `routes/web.php` (Post routes section)

---

## Likes & Comments

### Database Tables

**post_likes**
| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `post_id` | BIGINT | FK to posts table |
| `user_id` | BIGINT | FK to users table |
| `created_at` | TIMESTAMP | When like was created |

**post_comments**
| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `post_id` | BIGINT | FK to posts table |
| `user_id` | BIGINT | FK to users table |
| `content` | TEXT | Comment content |
| `parent_id` | BIGINT | FK for replies (nullable) |
| `created_at` | TIMESTAMP | When comment was created |

### Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| POST | `/posts/{post}/like` | `posts.like` | Toggle like on post |
| GET | `/posts/{post}/likes` | `posts.likes` | Get post likes |
| GET | `/posts/{post}/comments` | `posts.comments` | Get post comments |
| POST | `/posts/{post}/comments` | `posts.comments.store` | Add comment |
| DELETE | `/posts/{post}/comments/{comment}` | `posts.comments.destroy` | Delete comment |

### Notifications

| Type | Recipient | Trigger |
|------|-----------|---------|
| `post_liked` | Post owner | Someone likes their post |
| `post_commented` | Post owner | Someone comments on their post |
| `comment_replied` | Comment owner | Someone replies to their comment |

---

## Changelog

### Version 1.1 (November 28, 2025)
- Added likes functionality (toggle like/unlike)
- Added comments functionality
- Added nested replies support
- Added notifications for likes and comments
- Updated post views with social interaction buttons
- Created PostLike and PostComment models

### Version 1.0 (November 28, 2025)
- Initial post creation functionality
- Approval workflow (pending → approved/rejected)
- Super Admin post management panel
- Notification system integration
- Image upload support
- CSV export functionality
- My Posts page for users
- Auto-approval for Super Admin posts

---

*Document prepared for Alumni Portal - Post Management System*
