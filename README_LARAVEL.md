# Laravel ToDo List API

## Overview

This is a Laravel-based REST API for a ToDo List application with Kanban-style task management. The API supports user authentication using Laravel Sanctum and provides full CRUD operations for tasks across four columns: Backlog, In Progress, Review, and Done.

## Features

- **User Authentication**: Registration, login, logout using Laravel Sanctum
- **Task Management**: Create, read, update, delete tasks
- **Column-based Organization**: Tasks organized in Kanban columns
- **Search Functionality**: Search tasks by title and description
- **Pagination**: Paginated task listings
- **User Relationships**: Each user can only access their own tasks

## Technology Stack

- **Framework**: Laravel 10.x
- **Authentication**: Laravel Sanctum (Token-based)
- **Database**: MySQL (configurable)
- **ORM**: Eloquent
- **API**: RESTful API with JSON responses

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL or other supported database
- Node.js (for frontend assets, if needed)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd todo_laravel
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Environment Configuration**
```bash
cp .env.example .env
```

4. **Configure your database in `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_laravel
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Generate application key**
```bash
php artisan key:generate
```

6. **Run database migrations**
```bash
php artisan migrate
```

7. **Seed the database with sample data**
```bash
php artisan db:seed
```

8. **Start the development server**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Authentication

#### Register User
```http
POST /api/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "token": "1|abc123..."
}
```

#### Login User
```http
POST /api/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "token": "2|def456..."
}
```

#### Logout User
```http
POST /api/logout
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/user
Authorization: Bearer {token}
```

### Tasks

All task endpoints require authentication via Bearer token.

#### Get All Tasks
```http
GET /api/tasks
Authorization: Bearer {token}

# Optional query parameters:
# ?column=Backlog
# ?search=project
# ?page=1
# ?per_page=10
```

**Response:**
```json
{
    "tasks": [
        {
            "id": 1,
            "title": "Setup project",
            "description": "Initialize the project structure",
            "column": "Done",
            "user_id": 1,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        }
    ],
    "total": 8,
    "pages": 1,
    "current_page": 1
}
```

#### Create Task
```http
POST /api/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "New Task",
    "description": "Task description",
    "column": "Backlog"
}
```

#### Get Single Task
```http
GET /api/tasks/{id}
Authorization: Bearer {token}
```

#### Update Task
```http
PUT /api/tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Updated Task",
    "description": "Updated description",
    "column": "In Progress"
}
```

#### Delete Task
```http
DELETE /api/tasks/{id}
Authorization: Bearer {token}
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Tasks Table
```sql
CREATE TABLE tasks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    column ENUM('Backlog', 'In Progress', 'Review', 'Done') DEFAULT 'Backlog',
    user_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Personal Access Tokens Table (Sanctum)
```sql
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX personal_access_tokens_tokenable_type_tokenable_id_index (tokenable_type, tokenable_id)
);
```

## Models

### User Model
- **Relationships**: `hasMany(Task::class)`
- **Authentication**: Uses Laravel Sanctum for API tokens
- **Fillable**: name, email, password

### Task Model
- **Relationships**: `belongsTo(User::class)`
- **Scopes**: `byColumn($column)`, `search($term)`
- **Fillable**: title, description, column, user_id

## Sample Data

The application comes with seeders that create:

### Users
- John Doe (john@example.com) - password: password123
- Jane Smith (jane@example.com) - password: password123

### Tasks
- 8 sample tasks distributed across all columns
- Tasks are assigned to the seeded users

## Testing

### Manual Testing with cURL

1. **Register a user:**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password123"}'
```

2. **Login:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

3. **Get tasks (replace TOKEN with actual token):**
```bash
curl -X GET http://localhost:8000/api/tasks \
  -H "Authorization: Bearer TOKEN"
```

4. **Create a task:**
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"New Task","description":"Test task","column":"Backlog"}'
```

## Error Handling

The API returns appropriate HTTP status codes:

- **200**: Success
- **201**: Created
- **400**: Bad Request (validation errors)
- **401**: Unauthorized
- **404**: Not Found
- **422**: Unprocessable Entity (validation errors)
- **500**: Internal Server Error

Error responses include detailed messages:
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

## Security Features

- **Password Hashing**: Passwords are hashed using Laravel's Hash facade
- **Token Authentication**: Secure API tokens via Laravel Sanctum
- **CORS Configuration**: Properly configured for frontend integration
- **Input Validation**: All inputs are validated using Laravel's validation rules
- **Authorization**: Users can only access their own tasks

## Deployment

### Production Checklist

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Configure production database
4. Run `composer install --optimize-autoloader --no-dev`
5. Run `php artisan config:cache`
6. Run `php artisan route:cache`
7. Run `php artisan view:cache`
8. Set up proper web server configuration (Apache/Nginx)
9. Configure SSL certificate
10. Set up database backups

### Environment Variables

Key environment variables for production:
```env
APP_NAME="ToDo List API"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-secure-password

SANCTUM_STATEFUL_DOMAINS=your-frontend-domain.com
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Run the test suite
6. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

