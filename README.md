# Task Manager - Laravel Practical Test

A full-featured Task Manager application built with Laravel (Backend API) and Plain JavaScript with Bootstrap (Frontend).

## Table of Contents

### Backend (Laravel API)
- RESTful API with JSON responses
- Complete CRUD operations for tasks
- Form Request validation with custom rules
- Status transition control

### Frontend (Plain JS + Bootstrap)
- Clean, responsive Bootstrap 5 UI
- Task list with pagination
- Create/Edit task modals
- Status update with dropdown
- Delete functionality with confirmation

## Tech Stack

### Backend
- **Laravel**: 12.51 (Latest LTS)
- **PHP**: 8.2+
- **Database**: Mysql 

### Frontend
- **JavaScript**:  JS (ES6+)
- **CSS Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Template Engine**: Blade

## Requirements

- PHP >= 8.2
- Composer

## Installation

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd task-manager
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

The project uses mysql.cupdate your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Migrations

php artisan migrate

### Step 5: Run Seeders
php artisan db:seed

### Step 7: Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

### Validation Rules

1. **Title Validation**
   - Required field
   - Minimum length: 3 characters

2. **Due Date Validation**
   - Cannot be in the past
   - For high priority tasks: Must be within the next 7 days

3. **Status Transitions**
   - Allowed transitions:
     - `todo` → `in_progress`
     - `in_progress` → `done`
   - Not allowed:
     - `done` → anything (tasks cannot be reopened)
     - Any other direct transitions

4. **Default Values**
   - Status defaults to `todo` if not provided on creation

### UI Components

1. **Task List**
   - Card-based layout
   - Priority badges (color-coded)
   - Status dropdown with validation
   - Due date formatting (Today, Tomorrow, or date)
   - Edit and Delete actions

2. **Create Task Modal**
   - Form validation
   - Real-time error display
   - Date picker with minimum date validation

3. **Edit Task Modal**
   - Pre-filled with existing data
   - Same validation as create form

4. **Pagination**
   - Next/Previous buttons
   - Page number navigation
   - Disabled state for boundary pages
