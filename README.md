# RMO API - Resource Management Organization

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <strong>A complete Resource Management Organization API built with Laravel 12</strong>
</p>

## 🚀 Overview

RMO API is a comprehensive resource management system that provides multi-workspace project and task management capabilities. Built with Laravel 12 and Laravel Sanctum, it offers a robust, scalable solution for organizations to manage their projects, tasks, and team collaboration.

## ✨ Features

### 🔐 Authentication & Authorization
- **Laravel Sanctum** token-based authentication
- **Multi-workspace** architecture with role-based access
- **Admin/Member** role system
- **Workspace-scoped** data isolation

### 📊 Project Management
- **Workspace Management** - Create and manage multiple organizations
- **Project Tracking** - Full CRUD operations with progress tracking (0-100%)
- **Task Management** - Comprehensive task system with assignment, status tracking, priorities
- **Comment System** - Task-level collaboration with comments
- **Activity Logging** - Complete audit trail for all actions

### 🛡️ Security & Validation
- **Policy-based Authorization** - Comprehensive security controls
- **Input Validation** - Robust validation on all endpoints
- **CORS Support** - Ready for frontend integration
- **Rate Limiting** - Built-in protection against abuse

### 🧪 Testing & Data
- **Feature Tests** - Comprehensive test coverage
- **Database Seeders** - Realistic test data with factories
- **Demo Account** - Ready-to-use test credentials

## 🏗️ Architecture

### Database Schema
```
Users ←→ Workspaces (many-to-many with roles)
  ↓
Workspaces → Projects (one-to-many)
  ↓
Projects → Tasks (one-to-many)
  ↓
Tasks → Comments (one-to-many)
  ↓
Activities (polymorphic audit log)
```

### API Structure
- **RESTful API** with consistent JSON responses
- **Versioned endpoints** (`/api/v1/`)
- **Resource-based routing** with proper HTTP methods
- **Error handling** with standardized response format

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- SQLite (or MySQL/PostgreSQL)

### Installation

1. **Clone and Install Dependencies**
```bash
git clone <repository-url>
cd rmo-api
composer install
```

2. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
php artisan migrate:fresh --seed
```

4. **Start Development Server**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/v1`

## 🎯 Demo Account

Test the API immediately with the demo account:

- **Email:** `demo@example.com`
- **Password:** `password`
- **Role:** Admin of "Demo Company" workspace
- **Access:** 2 projects with 10 tasks total

## 📚 API Documentation

### Authentication Endpoints
```http
POST /api/v1/register    # Register new user + workspace
POST /api/v1/login       # User login
POST /api/v1/logout      # User logout
GET  /api/v1/user        # Get current user profile
```

### Workspace Management
```http
GET    /api/v1/workspaces        # List user's workspaces
POST   /api/v1/workspaces        # Create new workspace
GET    /api/v1/workspaces/{id}   # Get workspace details
PUT    /api/v1/workspaces/{id}   # Update workspace
DELETE /api/v1/workspaces/{id}   # Delete workspace
```

### Project Management
```http
GET    /api/v1/projects          # List projects (filter by workspace)
POST   /api/v1/projects          # Create new project
GET    /api/v1/projects/{id}     # Get project details
PUT    /api/v1/projects/{id}     # Update project
DELETE /api/v1/projects/{id}     # Delete project
```

### Task Management
```http
GET    /api/v1/tasks             # List tasks (filter by project)
POST   /api/v1/tasks             # Create new task
GET    /api/v1/tasks/{id}        # Get task details
PUT    /api/v1/tasks/{id}        # Update task
DELETE /api/v1/tasks/{id}        # Delete task
```

### Comments
```http
POST   /api/v1/tasks/{task}/comments  # Add comment to task
PUT    /api/v1/comments/{id}          # Update comment
DELETE /api/v1/comments/{id}          # Delete comment
```

## 🔐 Authorization Rules

| Resource | View | Create | Update | Delete |
|----------|------|--------|--------|--------|
| **Workspaces** | Members | Any User | Admins | Admins |
| **Projects** | Members | Members | Admins | Admins |
| **Tasks** | Members | Members | Members | Admins |
| **Comments** | Task Access | Task Access | Author Only | Author Only |

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

**Test Coverage:**
- ✅ User registration and workspace creation
- ✅ Authentication flow (login/logout)
- ✅ User profile access
- ✅ Database relationships
- ✅ Authorization policies

## 📊 Sample Data

The seeder creates realistic test data:

- **6 Users** (5 random + 1 demo user)
- **2 Workspaces** (1 random + 1 demo workspace)
- **5 Projects** (3 in random workspace + 2 in demo workspace)
- **40 Tasks** (30 in random workspace + 10 in demo workspace)

## 🔧 Development

### Database Commands
```bash
# Reset database with fresh data
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_example_table

# Create new model with factory
php artisan make:model Example -f
```

### API Testing
```bash
# Test login with demo account
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@example.com","password":"password"}'
```

## 📁 Project Structure

```
app/
├── Http/Controllers/Api/v1/    # API Controllers
├── Models/                     # Eloquent Models
├── Policies/                   # Authorization Policies
└── Providers/                  # Service Providers

database/
├── factories/                  # Model Factories
├── migrations/                 # Database Migrations
└── seeders/                    # Database Seeders

routes/
└── api.php                     # API Routes

tests/
└── Feature/                    # Feature Tests
```

## 🚀 Deployment

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Configure database connection
- [ ] Set up queue workers for notifications
- [ ] Configure CORS for frontend domain
- [ ] Set up logging and monitoring
- [ ] Configure rate limiting

### Environment Variables
```env
APP_NAME="RMO API"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rmo_api
DB_USERNAME=your_username
DB_PASSWORD=your_password

SANCTUM_STATEFUL_DOMAINS=your-frontend-domain.com
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

- **Documentation:** See `API_DOCUMENTATION.md` for complete API reference
- **Implementation:** See `IMPLEMENTATION_SUMMARY.md` for technical details
- **Seeding:** See `SEEDING_SUMMARY.md` for database setup guide

---

**Built with ❤️ using Laravel 12**
