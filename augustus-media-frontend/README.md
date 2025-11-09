# Augustus Media News Portal - Frontend

A modern Vue.js 3 frontend application for the Augustus Media News Portal, featuring comprehensive news management, role-based authentication, and responsive design with Tailwind CSS.

## Features

### Public Features
- **Latest News Display** - Browse published news articles with pagination
- **Trending News** - View most engaging articles using advanced algorithm
- **Search Functionality** - Real-time search articles by title
- **Responsive Design** - Mobile-first design with Tailwind CSS
- **View Counter** - Automatic view tracking for articles
- **Pagination** - Navigate through large sets of articles

### Admin Features
- **Role-Based Authentication** - Admin and Editor roles
- **Post Management** - CRUD operations for news articles
- **User Management** - Admin-only user management
- **Image Upload** - Support for article images
- **Dashboard** - Comprehensive admin interface
- **Draft System** - Save articles as drafts before publishing

## Technology Stack

- **Vue.js 3** - Progressive JavaScript framework with Composition API
- **Vite** - Fast build tool and development server
- **Vue Router 4** - Client-side routing with navigation guards
- **Pinia** - Modern state management for Vue.js
- **Tailwind CSS** - Utility-first CSS framework
- **Axios** - HTTP client for API communication
- **Headless UI** - Unstyled, accessible UI components
- **Heroicons** - Beautiful hand-crafted SVG icons

## Installation

### 1. Install Dependencies
```bash
npm install
```

### 2. Start Development Server
```bash
npm run dev
```

The application will be available at `http://localhost:3000`

### 3. Build for Production
```bash
npm run build
```

## Configuration

### API Configuration
The frontend is configured to communicate with the Laravel backend API. Update `src/api/axios.js` if needed:

```javascript
const api = axios.create({
  baseURL: "http://localhost:8000/api", 
});
```

## Usage

### Public Access
1. Visit `http://localhost:3000` to view latest news
2. Navigate to `/trending` for popular articles
3. Use `/search` to find specific articles
4. Click on any article to view details

### Admin Access
1. Navigate to `/login` and authenticate
2. Use admin credentials:
   - Email: `admin@augustus.com`
   - Password: `Admin@123`
3. Access admin panel at `/admin`
4. Manage posts at `/admin/posts`
5. Manage users at `/admin/users` (Admin only)

## Project Structure

```
src/
├── api/            # API configuration and interceptors
├── components/     # Reusable Vue components
├── pages/          # Page components
├── router/         # Vue Router configuration
├── store/          # Pinia stores
├── assets/         # Static assets
└── style.css       # Global styles
```

## API Integration

The frontend integrates with these Laravel backend endpoints:

- `POST /api/login` - User authentication
- `POST /api/logout` - User logout
- `GET /api/posts` - Fetch posts with pagination/search
- `GET /api/posts/{id}` - Fetch single post (increments views)
- `GET /api/trending` - Fetch trending posts
- `POST /api/posts` - Create new post (Auth required)
- `PUT /api/posts/{id}` - Update post (Auth required)
- `DELETE /api/posts/{id}` - Delete post (Auth required)
- `GET /api/users` - Fetch users (Admin only)
- `POST /api/users` - Create user (Admin only)
- `PUT /api/users/{id}` - Update user (Admin only)
- `DELETE /api/users/{id}` - Delete user (Admin only)

## Styling

This project uses Tailwind CSS for styling with:
- Responsive design utilities
- Custom component styles
- Accessibility features

## Development

### Available Scripts
- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run preview` - Preview production build


## Deployment

### Docker Deployment
The project includes Docker configuration:

```bash
docker build -t augustus-media-frontend .
docker run -p 3000:80 augustus-media-frontend
```

### Docker Setup

1. **Start all services with one command**
   ```bash
   docker-compose up -d
   ```

2. **Access the application**
   ```
   Application: http://localhost
   Frontend: http://localhost:5173
   Backend API: http://localhost:8000
   ```

## Authentication & Roles

### User Roles:
- **Public**: View published articles, search, trending
- **Editor**: All public features + manage posts
- **Admin**: All editor features + manage users

### Default Credentials:
```
Email: admin@augustus.com
Password: Admin@123

Email: editor@augustus.com
Password: Editor@123
```

## UI Components

### Pages:
- `NewsList.vue` - Homepage with article grid and search
- `NewsDetail.vue` - Individual article view
- `TrendingNews.vue` - Trending articles by views
- `Login.vue` - Authentication form
- `AdminDashboard.vue` - Admin panel with tabs
- `ManagePosts.vue` - Post management interface
- `ManageUsers.vue` - User management (Admin only)

### Components:
- `Navbar.vue` - Navigation with role-based links
- `PostCard.vue` - Article preview card with metadata

## Configuration

### Environment Variables:
Create a `.env` file in the root directory:
```env
VITE_API_URL=http://localhost:8000/api
```

### Tailwind Configuration:
Tailwind CSS v4 is configured in `tailwind.config.js` with custom content paths.