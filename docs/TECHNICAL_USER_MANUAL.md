# KingSmart Farm Management System - Technical User Manual

## Table of Contents
1. [System Overview](#system-overview)
2. [Technical Architecture](#technical-architecture)
3. [Installation & Setup](#installation--setup)
4. [Role-Based Access Control](#role-based-access-control)
5. [Database Structure](#database-structure)
6. [Code Structure](#code-structure)
7. [API Documentation](#api-documentation)
8. [Security Implementation](#security-implementation)
9. [Performance Optimization](#performance-optimization)
10. [Troubleshooting](#troubleshooting)
11. [Development Guidelines](#development-guidelines)

---

## System Overview

**KingSmart Farm Management System** is a comprehensive Laravel-based web application designed for managing modern dairy and agricultural operations. The system implements a sophisticated role-based access control system with real-time monitoring capabilities.

### Technical Specifications
- **Framework**: Laravel 10.x
- **PHP Version**: 8.1+
- **Database**: MySQL 8.0+
- **Frontend**: AdminLTE 3.x with Bootstrap 4
- **JavaScript**: jQuery, Chart.js
- **Authentication**: Laravel Sanctum
- **Real-time Features**: AJAX polling
- **Responsive Design**: Mobile-first approach

---

## Technical Architecture

### MVC Architecture
The system follows Laravel's MVC (Model-View-Controller) pattern:

```
app/
├── Http/
│   ├── Controllers/          # Business logic
│   ├── Middleware/          # Request filtering
│   └── Kernel.php          # Middleware registration
├── Models/                 # Data models and relationships
└── Providers/             # Service providers

resources/
├── views/
│   ├── layouts/           # Master templates
│   ├── dashboard/         # Role-specific dashboards
│   └── components/        # Reusable UI components
└── assets/               # CSS/JS source files

database/
├── migrations/           # Database schema
├── seeders/             # Sample data
└── factories/           # Test data generation
```

### Role-Based Access Control (RBAC)

#### Permission System Implementation

**User Model Enhancement** (`app/Models/User.php`):
```php
// Core permission methods
public function canAccessLivestock(): bool
public function canAccessMilk(): bool
public function canAccessFeed(): bool
public function canAccessHR(): bool
public function canAccessAgriculture(): bool
public function canAccessFleet(): bool
public function canAccessFinance(): bool
public function canAccessInsurance(): bool
public function canAccessHealthRecords(): bool
public function canAccessPayroll(): bool

// Role utility methods
public function getRoleDisplayName(): string
public function getRoleColor(): string
public function getRolePriority(): int
public function hasAnyRole(array $roles): bool
```

#### Middleware Implementation

**CheckRole Middleware** (`app/Http/Middleware/CheckRole.php`):
```php
public function handle(Request $request, Closure $next, ...$roles)
{
    if (!Auth::check()) {
        return redirect('login');
    }

    $user = Auth::user();
    
    if (!in_array($user->role, $roles)) {
        abort(403, 'Access denied. You do not have permission to access this resource.');
    }

    return $next($request);
}
```

#### Route Protection
```php
// Example route protection
Route::middleware(['auth', 'role:admin,farm_manager'])->group(function () {
    Route::resource('fields', FieldController::class);
    Route::resource('crops', CropController::class);
});

Route::middleware(['auth', 'role:admin,accountant'])->group(function () {
    Route::resource('financial-statements', FinancialStatementController::class);
    Route::resource('employee-payrolls', EmployeePayrollController::class);
});
```

---

## Installation & Setup

### System Requirements
- PHP 8.1 or higher
- MySQL 8.0 or higher
- Composer 2.x
- Node.js 16+ (for asset compilation)
- Apache/Nginx web server

### Installation Steps

1. **Clone Repository**
```bash
git clone https://github.com/your-repo/kingsmart-farm.git
cd kingsmart-farm
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
# Configure database in .env file
php artisan migrate
php artisan db:seed
```

5. **Asset Compilation**
```bash
npm run dev
# or for production
npm run production
```

6. **Storage Linking**
```bash
php artisan storage:link
```

### Environment Variables

```env
# Application
APP_NAME="KingSmart Farm"
APP_ENV=production
APP_KEY=base64:your-key-here
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kingsmart_farm
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Cache & Session
CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

---

## Database Structure

### Core Tables

#### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('admin', 'farm_manager', 'veterinarian', 'milker', 'accountant', 'user') NOT NULL DEFAULT 'user',
    phone VARCHAR(255),
    address TEXT,
    avatar VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    password VARCHAR(255) NOT NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Livestock Management
```sql
-- Cows table
CREATE TABLE cows (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    tag_id VARCHAR(255) UNIQUE NOT NULL,
    breed VARCHAR(255),
    date_of_birth DATE,
    gender ENUM('male', 'female') NOT NULL,
    status ENUM('active', 'sold', 'dead', 'transferred') DEFAULT 'active',
    reproductive_status ENUM('open', 'pregnant', 'inseminated', 'lactating', 'dry'),
    current_weight DECIMAL(8,2),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Health records table
CREATE TABLE health_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cow_id BIGINT UNSIGNED NOT NULL,
    diagnosis TEXT NOT NULL,
    symptoms TEXT,
    treatment TEXT,
    medication VARCHAR(255),
    status ENUM('active', 'monitoring', 'resolved') DEFAULT 'active',
    notes TEXT,
    created_by BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (cow_id) REFERENCES cows(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)
);
```

### Model Relationships

```php
// User Model relationships
public function healthRecords()
{
    return $this->hasMany(HealthRecord::class, 'created_by');
}

public function employeeTasks()
{
    return $this->hasMany(EmployeeTask::class, 'assigned_to');
}

// Cow Model relationships
public function healthRecords()
{
    return $this->hasMany(HealthRecord::class);
}

public function milkRecords()
{
    return $this->hasMany(MilkRecord::class);
}

public function weightRecords()
{
    return $this->hasMany(WeightRecord::class);
}
```

---

## Code Structure

### Controller Architecture

**Base Controller Pattern**:
```php
abstract class BaseController extends Controller
{
    protected function checkPermission($permission)
    {
        if (!auth()->user()->$permission()) {
            abort(403, 'Access denied');
        }
    }
    
    protected function getCommonData()
    {
        return [
            'user' => auth()->user(),
            'notifications' => $this->getNotifications(),
        ];
    }
}
```

**Dashboard Controller** (`app/Http/Controllers/DashboardController.php`):
```php
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;
        
        // Common data for all dashboards
        $data = [
            'user' => $user,
            'role' => $role
        ];
        
        // Role-specific dashboard data
        switch ($role) {
            case 'admin':
                $this->adminDashboard($data);
                break;
            case 'farm_manager':
                $this->farmManagerDashboard($data);
                break;
            case 'veterinarian':
                $this->veterinarianDashboard($data);
                break;
            // ... other roles
        }
        
        return view('dashboard', $data);
    }
}
```

### View Architecture

**Master Layout** (`resources/views/layouts/dashboard.blade.php`):
```blade
<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.head')
    @yield('css')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        @include('layouts.partials.navbar')
        @include('layouts.sidebar')
        
        <div class="content-wrapper">
            @yield('content_header')
            @yield('content')
        </div>
        
        @include('layouts.partials.footer')
    </div>
    
    @include('layouts.partials.scripts')
    @yield('js')
</body>
</html>
```

**Dynamic Sidebar** (`resources/views/layouts/sidebar.blade.php`):
- Role-based menu visibility using `Auth::user()->canAccess*()` methods
- Real-time statistics display
- Professional styling with animations
- Mobile-responsive design

---

## Security Implementation

### Authentication & Authorization

1. **Multi-layered Security**:
   - Client-side UI hiding (sidebar permissions)
   - Server-side middleware protection
   - Database-level constraints

2. **CSRF Protection**:
   - All forms include `@csrf` tokens
   - AJAX requests include CSRF headers

3. **Input Validation**:
```php
// Form request validation example
public function rules()
{
    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:admin,farm_manager,veterinarian,milker,accountant,user',
        'password' => 'required|min:8|confirmed',
    ];
}
```

4. **SQL Injection Prevention**:
   - Eloquent ORM usage
   - Parameterized queries
   - Input sanitization

### Data Protection

1. **Password Security**:
   - Bcrypt hashing
   - Minimum complexity requirements
   - Password confirmation

2. **Session Management**:
   - Secure session configuration
   - Session timeout
   - HTTPS enforcement

---

## Performance Optimization

### Database Optimization

1. **Query Optimization**:
```php
// Eager loading to prevent N+1 queries
$cows = Cow::with(['healthRecords', 'milkRecords', 'weightRecords'])
    ->where('status', 'active')
    ->get();

// Selective field loading
$users = User::select('id', 'name', 'role')
    ->where('is_active', true)
    ->get();
```

2. **Indexing Strategy**:
```sql
-- Performance-critical indexes
CREATE INDEX idx_cows_status ON cows(status);
CREATE INDEX idx_health_records_cow_status ON health_records(cow_id, status);
CREATE INDEX idx_milk_records_date ON milk_records(record_date);
CREATE INDEX idx_users_role_active ON users(role, is_active);
```

### Caching Strategy

```php
// Cache configuration in config/cache.php
'default' => env('CACHE_DRIVER', 'redis'),

// Usage example
Cache::remember('farm_statistics', 3600, function () {
    return [
        'total_cows' => Cow::where('status', 'active')->count(),
        'milk_today' => MilkRecord::whereDate('record_date', today())->sum('quantity'),
        // ... other statistics
    ];
});
```

---

## API Documentation

### RESTful Endpoints

#### Livestock Management
```
GET    /api/cows                 # List all cows
POST   /api/cows                 # Create new cow
GET    /api/cows/{id}            # Show specific cow
PUT    /api/cows/{id}            # Update cow
DELETE /api/cows/{id}            # Delete cow
```

#### Health Records
```
GET    /api/health-records       # List health records
POST   /api/health-records       # Create health record
GET    /api/health-records/{id}  # Show specific record
PUT    /api/health-records/{id}  # Update record
```

### API Response Format

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Bessie",
        "tag_id": "COW001",
        "breed": "Holstein",
        "status": "active",
        "created_at": "2025-01-01T00:00:00Z",
        "updated_at": "2025-01-01T00:00:00Z"
    },
    "message": "Operation successful"
}
```

---

## Troubleshooting

### Common Issues

1. **Permission Denied Errors**:
   - Check user role assignments
   - Verify middleware configuration
   - Review route permissions

2. **Database Connection Issues**:
   - Verify database credentials in `.env`
   - Check MySQL service status
   - Test connection manually

3. **Asset Loading Problems**:
   - Run `npm run production`
   - Clear browser cache
   - Check storage link: `php artisan storage:link`

### Debug Mode

```php
// Enable debug mode in .env
APP_DEBUG=true
APP_LOG_LEVEL=debug

// Log debugging information
Log::debug('User attempting access', ['user_id' => auth()->id(), 'role' => auth()->user()->role]);
```

---

## Development Guidelines

### Code Standards

1. **Laravel Standards**:
   - Follow PSR-12 coding standards
   - Use Laravel naming conventions
   - Implement proper error handling

2. **Database Migrations**:
```php
// Always create reversible migrations
public function up()
{
    Schema::create('table_name', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('table_name');
}
```

### Testing

1. **Unit Tests**:
```php
public function test_user_can_access_livestock_with_proper_role()
{
    $user = User::factory()->create(['role' => 'farm_manager']);
    $this->assertTrue($user->canAccessLivestock());
}
```

2. **Feature Tests**:
```php
public function test_admin_can_access_dashboard()
{
    $admin = User::factory()->create(['role' => 'admin']);
    
    $response = $this->actingAs($admin)->get('/dashboard');
    
    $response->assertStatus(200);
    $response->assertViewIs('dashboard');
}
```

### Version Control

1. **Git Workflow**:
   - Use feature branches
   - Write descriptive commit messages
   - Create pull requests for code review

2. **Environment Management**:
   - Never commit `.env` files
   - Use `.env.example` for documentation
   - Maintain separate environments (dev, staging, production)

---

## Deployment

### Production Deployment

1. **Server Configuration**:
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/kingsmart-farm/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

2. **Optimization Commands**:
```bash
# Production optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

### Monitoring

1. **Log Monitoring**:
   - Monitor `storage/logs/laravel.log`
   - Set up log rotation
   - Implement error alerting

2. **Performance Monitoring**:
   - Database query monitoring
   - Response time tracking
   - Memory usage monitoring

---

This technical manual provides comprehensive information for developers and system administrators working with the KingSmart Farm Management System. For additional support, refer to the Laravel documentation and the system's inline code comments.
