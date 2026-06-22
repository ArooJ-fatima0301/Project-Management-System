# Project Management System

A full-featured project management system built with Laravel.

## Features
- Authentication (register, login, password reset, email verification)
- Role-based access control (Admin, Manager, Employee)
- Project management with team members
- Task tracking with priorities and statuses
- Dashboard with key metrics and team productivity
- REST API with Laravel Sanctum
- Email notifications via queued jobs
- Activity logging for all CRUD operations
- Feature tests

## Requirements
- PHP >= 8.1
- Composer
- MySQL
- Node.js & npm

## Setup Instructions

### 1. Clone and install
```bash
git clone <https://github.com/ArooJ-fatima0301/Project-Management-System>
cd project-management-system
composer install
npm install
```

### 2. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` with your database and mail credentials.

### 3. Database setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Build assets
```bash
npm run build
```

### 5. Start the server
```bash
php artisan serve
php artisan queue:work   # Run in a separate terminal for email jobs
```

Visit: http://localhost:8000

## Test Accounts
| Role     | Email              | Password |
|----------|--------------------|----------|
| Admin    | admin@pms.com      | password |
| Manager  | manager@pms.com    | password |
| Employee | alice@pms.com      | password |

## API Documentation

Base URL: `http://localhost:8000/api/v1`

### Auth Endpoints
| Method | Endpoint    | Description          |
|--------|-------------|----------------------|
| POST   | /register   | Register new user    |
| POST   | /login      | Login and get token  |
| POST   | /logout     | Logout (auth needed) |
| GET    | /me         | Get current user     |

### Project Endpoints (auth required)
| Method | Endpoint         | Description          |
|--------|------------------|----------------------|
| GET    | /projects        | List all projects    |
| POST   | /projects        | Create project       |
| GET    | /projects/{id}   | Get project details  |
| PUT    | /projects/{id}   | Update project       |
| DELETE | /projects/{id}   | Delete project       |

### Task Endpoints (auth required)
| Method | Endpoint      | Description      |
|--------|---------------|------------------|
| GET    | /tasks        | List all tasks   |
| POST   | /tasks        | Create task      |
| GET    | /tasks/{id}   | Get task details |
| PUT    | /tasks/{id}   | Update task      |
| DELETE | /tasks/{id}   | Delete task      |

### Dashboard
| Method | Endpoint    | Description              |
|--------|-------------|--------------------------|
| GET    | /dashboard  | Get dashboard statistics |

### API Request Examples

**Login:**
```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"manager@pms.com","password":"password"}'
```

**Create Project (use token from login):**
```bash
curl -X POST http://localhost:8000/api/v1/projects \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"My Project","start_date":"2024-01-01","end_date":"2024-12-31","status":"active"}'
```

## Running Tests
```bash
php artisan test
```
