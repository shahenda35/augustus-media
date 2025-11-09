# Augustus Media News Portal

A modern, full-stack news portal built with Laravel and Vue.js, featuring role-based access control, image uploads, and responsive design.

## Project Structure

This project is organized into separate components:

- **[Backend](./augustus-media-backend/README.md)** - Laravel API server with authentication and database management
- **[Frontend](./augustus-media-frontend/README.md)** - Vue.js application with responsive UI and state management

## Features

- **Authentication & Authorization**: Role-based access (Admin/Editor)
- **Post Management**: Create, edit, delete posts with rich content
- **Image Uploads**: Featured images with preview and validation
- **Content Status**: Draft and published states
- **Search & Filtering**: Advanced search capabilities
- **Trending Posts**: View tracking and trending algorithms
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Security**: CSRF protection, input validation, secure file uploads

## Tech Stack

### Backend
- **Laravel 10+** - PHP framework
- **MySQL 8.0** - Database
- **Laravel Sanctum** - API authentication
- **Docker** - Containerization

### Frontend
- **Vue.js 3** - Progressive framework
- **Vite** - Build tool
- **Vue Router** - Client-side routing
- **Pinia** - State management
- **Tailwind CSS** - Utility-first CSS
- **Axios** - HTTP client

## Prerequisites

- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Composer
- Docker & Docker Compose (optional)

## Quick Start

### Option 1: Docker 

```bash
# Clone the repository
git clone https://github.com/shahenda35/augustus-media
cd augustus-media

# Start with Docker
cd augustus-media-backend
docker-compose up -d

# Setup database
docker-compose exec app php artisan migrate:fresh --seed
docker-compose exec app php artisan storage:link
```

### Option 2: Local Development

#### Quick Commands
```bash
# Backend (in augustus-media-backend/)
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve

# Frontend (in augustus-media-frontend/)
npm install
npm run dev
```

## Configuration

### Environment Variables

#### Backend (.env)
```env
APP_NAME="Augustus Media"
APP_ENV=local
APP_KEY=base64:your-app-key
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=augustus_media
DB_USERNAME=root
DB_PASSWORD=

# For Docker
DB_HOST=mysql
DB_PASSWORD=root
```

#### Frontend (.env)
```env
VITE_API_URL=http://localhost:8000/api
```

## Default Users

The application is seeded with test users:

**Admin User:**
- Email: admin@augustus.com
- Password: Admin@123

**Editor User:**
- Email: editor@augustus.com
- Password: Editor@123

## Project Structure

```
augustus-media/
├── augustus-media-backend/          # Laravel API backend
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   ├── Policies/
│   │   └── Resources/
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── factories/
│   ├── docker-compose.yml
│   └── dockerfile
├── augustus-media-frontend/         # Vue.js frontend
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── router/
│   │   ├── store/
│   │   └── api/
│   ├── docker-compose.yml
│   └── dockerfile
└── README.md
```

## API Endpoints

### Authentication
```
POST /api/login          # User login
POST /api/logout         # User logout
GET  /api/user           # Get authenticated user
```

### Posts
```
GET    /api/posts        # List posts (with pagination)
GET    /api/posts/{id}   # Get single post
POST   /api/posts        # Create post (auth required)
PUT    /api/posts/{id}   # Update post (auth required)
DELETE /api/posts/{id}   # Delete post (auth required)
```

### Special Endpoints
```
GET /api/trending        # Get trending posts
GET /api/search         # Search posts
```

## Testing

### Backend Tests
```bash
cd augustus-media-backend
php artisan test
```

### Frontend Tests
```bash
cd augustus-media-frontend
npm run test
```

## Deployment

### Production Environment

1. **Backend Deployment:**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Frontend Deployment:**
   ```bash
   npm run build
   # Deploy dist/ folder to your web server
   ```

3. **Docker Deployment:**
   ```bash
   docker-compose -f docker-compose.prod.yml up -d
   ```