# RMO API Documentation

## Overview
This is the API documentation for the RMO (Resource Management Organization) MVP built with Laravel 12 and Laravel Sanctum for authentication.

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication
The API uses Laravel Sanctum for token-based authentication. Include the token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Endpoints

### Authentication

#### Register
```http
POST /api/v1/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "workspace_name": "My Company"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2025-01-27T05:38:00.000000Z",
        "updated_at": "2025-01-27T05:38:00.000000Z"
    },
    "workspace": {
        "id": 1,
        "name": "My Company",
        "slug": "my-company",
        "created_at": "2025-01-27T05:38:00.000000Z",
        "updated_at": "2025-01-27T05:38:00.000000Z"
    },
    "token": "1|abc123..."
}
```

#### Login
```http
POST /api/v1/login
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
    "token": "1|abc123..."
}
```

#### Logout
```http
POST /api/v1/logout
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/v1/user
Authorization: Bearer {token}
```

### Workspaces

#### List Workspaces
```http
GET /api/v1/workspaces
Authorization: Bearer {token}
```

#### Create Workspace
```http
POST /api/v1/workspaces
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "New Workspace"
}
```

#### Get Workspace
```http
GET /api/v1/workspaces/{id}
Authorization: Bearer {token}
```

#### Update Workspace
```http
PUT /api/v1/workspaces/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Updated Workspace Name"
}
```

#### Delete Workspace
```http
DELETE /api/v1/workspaces/{id}
Authorization: Bearer {token}
```

### Projects

#### List Projects
```http
GET /api/v1/projects
Authorization: Bearer {token}

# Optional query parameters:
# ?workspace_id=1
```

#### Create Project
```http
POST /api/v1/projects
Authorization: Bearer {token}
Content-Type: application/json

{
    "workspace_id": 1,
    "name": "New Project",
    "description": "Project description",
    "progress": 0
}
```

#### Get Project
```http
GET /api/v1/projects/{id}
Authorization: Bearer {token}
```

#### Update Project
```http
PUT /api/v1/projects/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Updated Project Name",
    "description": "Updated description",
    "progress": 50
}
```

#### Delete Project
```http
DELETE /api/v1/projects/{id}
Authorization: Bearer {token}
```

### Tasks

#### List Tasks
```http
GET /api/v1/tasks
Authorization: Bearer {token}

# Optional query parameters:
# ?project_id=1
```

#### Create Task
```http
POST /api/v1/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "project_id": 1,
    "title": "New Task",
    "description": "Task description",
    "assignee_id": 2,
    "due_date": "2025-02-01",
    "priority": 2,
    "status": "todo"
}
```

**Priority values:**
- 1 = Low
- 2 = Medium (default)
- 3 = High

**Status values:**
- todo (default)
- in_progress
- done

#### Get Task
```http
GET /api/v1/tasks/{id}
Authorization: Bearer {token}
```

#### Update Task
```http
PUT /api/v1/tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Updated Task Title",
    "status": "in_progress",
    "assignee_id": 3
}
```

#### Delete Task
```http
DELETE /api/v1/tasks/{id}
Authorization: Bearer {token}
```

### Comments

#### Add Comment to Task
```http
POST /api/v1/tasks/{task_id}/comments
Authorization: Bearer {token}
Content-Type: application/json

{
    "body": "This is a comment on the task"
}
```

#### Update Comment
```http
PUT /api/v1/comments/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "body": "Updated comment text"
}
```

#### Delete Comment
```http
DELETE /api/v1/comments/{id}
Authorization: Bearer {token}
```

## Authorization Rules

### Workspaces
- **View**: User must be a member of the workspace
- **Create**: Any authenticated user
- **Update/Delete**: Only workspace admins

### Projects
- **View**: User must be a member of the project's workspace
- **Create**: User must be a member of the workspace
- **Update/Delete**: Only workspace admins

### Tasks
- **View/Update**: User must be a member of the task's project workspace
- **Create**: User must be a member of the project's workspace
- **Delete**: Only workspace admins

### Comments
- **Create**: User must have access to the task
- **Update/Delete**: Only the comment author

## Error Responses

All error responses follow this format:

```json
{
    "message": "Error description",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

**Common HTTP Status Codes:**
- 200: Success
- 201: Created
- 400: Bad Request
- 401: Unauthorized
- 403: Forbidden
- 404: Not Found
- 422: Validation Error
- 500: Server Error

## Example Complete Flow

1. **Register a new user:**
```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "workspace_name": "Acme Corp"
  }'
```

2. **Create a project:**
```bash
curl -X POST http://localhost:8000/api/v1/projects \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "workspace_id": 1,
    "name": "Website Redesign",
    "description": "Complete website redesign project"
  }'
```

3. **Create a task:**
```bash
curl -X POST http://localhost:8000/api/v1/tasks \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "project_id": 1,
    "title": "Design homepage mockup",
    "description": "Create wireframes and mockups for the new homepage",
    "priority": 3,
    "status": "todo"
  }'
```

4. **Assign and update task:**
```bash
curl -X PUT http://localhost:8000/api/v1/tasks/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "assignee_id": 1,
    "status": "in_progress"
  }'
```

5. **Add a comment:**
```bash
curl -X POST http://localhost:8000/api/v1/tasks/1/comments \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "body": "Started working on the wireframes. Will have first draft by Friday."
  }'
```

## Database Schema

### Tables
- `users` - User accounts
- `workspaces` - Organizations/companies
- `workspace_user` - Pivot table for workspace membership
- `projects` - Projects within workspaces
- `tasks` - Tasks within projects
- `comments` - Comments on tasks
- `activities` - Activity log for audit trail

### Key Relationships
- Users belong to many Workspaces (with roles)
- Workspaces have many Projects
- Projects have many Tasks
- Tasks belong to Users (creator/assignee)
- Tasks have many Comments
- Activities track all changes

## Getting Started

1. **Install dependencies:**
```bash
composer install
```

2. **Set up environment:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Run migrations:**
```bash
php artisan migrate
```

4. **Start the server:**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/v1`
