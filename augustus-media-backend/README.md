# Augustus Media News Portal - Backend

Laravel API server for the Augustus Media News Portal, providing authentication, content management, and data persistence for the news platform.

## Features

-   **Laravel 10+ Backend API** with Laravel Sanctum authentication
-   **Role-based Access Control** (Admin & Editor roles)
-   **Complete CRUD Operations** for news posts and user management
-   **Public News Display** with views counter and trending system
-   **Advanced Search** and pagination
-   **Comprehensive Testing** with PHPUnit and Data-Driven Testing (DDT)
-   **Docker Environment** for easy deployment
-   **Algorithmic Trending** system based on views and freshness

## Requirements

-   Docker & Docker Compose (recommended)
-   PHP 8.1+
-   Composer
-   MySQL 8.0+

## Default Users

After running seeders, you can use these test accounts:

### Admin User

-   **Email:** `admin@augustus.com`
-   **Password:** `Admin@123`
-   **Permissions:** Full access to manage users and all posts

### Editor User

-   **Email:** `editor@agustus.com`
-   **Password:** `Editor@123`
-   **Permissions:** Can manage only their own posts

## API Endpoints

### Authentication

-   `POST /api/login` - User login
-   `POST /api/logout` - User logout (authenticated)

### Posts (Public)

-   `GET /api/posts` - List published posts (with pagination & search)
-   `GET /api/posts/{post}` - View single post (increments views)
-   `GET /api/trending` - Get trending posts

### Posts (Authenticated)

-   `POST /api/posts` - Create new post
-   `PUT /api/posts/{post}` - Update post (own posts for editors, all for admin)
-   `DELETE /api/posts/{post}` - Delete post (own posts for editors, all for admin)

### Users (Admin Only)

-   `GET /api/users` - List all users
-   `POST /api/users` - Create new user
-   `PUT /api/users/{user}` - Update user
-   `DELETE /api/users/{user}` - Delete user

## Testing

Run the comprehensive test suite:

```bash
# Inside the app container
docker-compose exec app php artisan test

# Or locally if you have PHP setup
php artisan test
```

## Manual Setup (Without Docker)

1. **Install Dependencies:**

    ```bash
    composer install
    npm install
    ```

2. **Environment Setup:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3. **Database Setup:**

    ```bash
    # Create database 'augustus_media'
    php artisan migrate --seed
    php artisan storage:link
    ```

4. **Run Application:**
    ```bash
    php artisan serve
    ```

## Algorithm Challenge

**Trending Posts Algorithm:**

```php
score = (views * 0.7) + (freshness * 0.3)
freshness = inverse of post age (more recent → higher score)
```

The `TrendingService` implements this algorithm to return the top 5 most engaging posts, balancing between popular content (views) and fresh content (recent posts).

## Architecture

### Backend (Laravel)

-   **Controllers:** RESTful API controllers with proper authorization
-   **Models:** Eloquent models with relationships and business logic
-   **Requests:** Form Request validation classes
-   **Resources:** API response transformation
-   **Services:** Business logic separation (TrendingService)
-   **Policies:** Authorization logic
-   **Tests:** Feature tests with DDT implementation

### Database Schema

-   **Users:** id, name, email, password, role (admin/editor), is_active, timestamps
-   **Posts:** id, title, slug, short_description, content, image, status, published_at, views, user_id, timestamps

### Key Features

-   **Role-based Authorization:** Admins can manage everything, editors only their own posts
-   **Views Counter:** Automatic increment on post access
-   **Slug Generation:** Automatic SEO-friendly URL generation
-   **Image Upload:** File storage for post images
-   **Status Management:** Draft/Published workflow

## Docker Services

-   **app:** Laravel application (PHP-FPM)
-   **nginx:** Web server
-   **mysql:** MySQL 8.0 database
-   **phpmyadmin:** Database administration tool

## 🚀 Deployment

The application is Docker-ready for easy deployment:

```bash
docker-compose up --build -d
```
