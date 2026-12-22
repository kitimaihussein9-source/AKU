# AKU Equipment Management System

A web-based equipment management system for **Aga Khan University** built with PHP, MySQL, Bootstrap 5, and JavaScript.

## Features

- **Role-based access**: Admin, Student, Lecturer, IT Coordinator
- **Equipment management**: Add, view, delete equipment with image uploads
- **Issue/Return workflow**: Request, approve, reject, and return equipment
- **Dashboard statistics**: Total, Issued, Available, Lost, Under Repair
- **Maintenance tracking**: Schedule and track equipment repairs
- **Software license management**: Track software licenses and assignments
- **Reports**: Equipment by department, status, and request summaries
- **Audit log**: Track all system actions
- **Notifications**: Real-time alerts for requests and approvals
- **Equipment gallery**: Visual card-based equipment display

## Requirements

- PHP 7.4+ (with PDO MySQL extension)
- MySQL 5.7+ or MariaDB
- Apache/Nginx web server (XAMPP recommended)
- Modern web browser

## Installation (XAMPP)

### 1. Copy project to web root

Copy the `equipment` folder to your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\equipment\
```

Or create a junction (symlink) from htdocs to your project folder:

```cmd
mklink /J C:\xampp\htdocs\equipment C:\Users\User\Desktop\AKU\equipment
```

Then open: **http://localhost/equipment/**

### 2. Create the database

1. Start **Apache** and **MySQL** in XAMPP Control Panel
2. Open the installer: **http://localhost/equipment/setup.php**. It creates or updates the single `aku_equipment` database and preserves existing records.

Alternatively, open **http://localhost/phpmyadmin**, choose **Import**, and import `equipment/database/schema.sql`. It is the one complete schema for this application, including lost-item tracking and upgrades for older installations. It can be imported again safely.

Or run from command line:
```bash
mysql -u root -p < database/schema.sql
```

### 3. Configure database (if needed)

Edit `equipment/includes/config.php` if your MySQL credentials differ:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aku_equipment');
```

### 4. Access the system

Open in browser: **http://localhost/equipment/**

## Demo Login Accounts

| Username   | Password   | Role           |
|-----------|------------|----------------|
| AKU_TZ    | password   | Admin          |
| student1  | password   | Student        |
| lecturer1 | password   | Lecturer       |
| it_coord  | password   | IT Coordinator |

The schema contains the tables used by every page: users, equipment, equipment requests, maintenance, software licenses, audit log, and notifications. Lost-item details and compatibility upgrades for older installations are included in `database/schema.sql`; there is no separate migration file to import. The application connects only to `aku_equipment`; other databases in MySQL are not used by this project. In the current XAMPP installation, the matching preview database was merged into `aku_equipment`; its original `schema` database has been left untouched as a backup.

### Registration

New users can register at **http://localhost/equipment/register.php**

- Students and Lecturers can self-register
- Admin and IT Coordinator accounts are created by administrators only
- After registration, log in with your new credentials

## Project Structure

```
equipment/
├── admin/              # Admin pages
├── student/            # Student pages
├── lecturer/           # Lecturer pages
├── it_coordinator/     # IT Coordinator pages
├── api/                # AJAX API handlers
├── assets/
│   ├── css/style.css   # Custom AKU theme
│   ├── js/main.js      # JavaScript functions
│   └── images/         # AKU logo
├── database/
│   └── schema.sql      # Database schema + sample data
├── includes/           # Shared PHP includes
├── uploads/            # Equipment image uploads
├── index.php           # Login page
├── register.php        # User registration
└── logout.php
```

## User Roles

### Admin
- Full system access
- Add/manage equipment
- Approve/reject requests
- View reports and audit logs
- Manage maintenance and software licenses

### Student / Lecturer
- Browse available equipment
- Submit equipment requests
- View request status
- Return issued equipment

### IT Coordinator
- Manage equipment and maintenance
- Approve/reject equipment requests
- Handle issues and returns

## License

Built for Aga Khan University - Educational use.
