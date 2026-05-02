# MySQL Database Setup Guide

This guide will help you set up MySQL for the hospital management system.

## Prerequisites

1. MySQL Server installed and running
2. Database user with appropriate permissions
3. PHP MySQL extensions enabled (pdo_mysql)

## Database Setup Steps

### 1. Create Database

Connect to MySQL and create the database:

```sql
CREATE DATABASE hospital_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Create Database User (Optional)

If you want a dedicated user for the application:

```sql
CREATE USER 'hospital_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON hospital_management.* TO 'hospital_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Update Environment Configuration

Update your `.env` file with the correct database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_management
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 4. Test Connection

Run the following command to test the database connection:

```bash
php artisan migrate:status
```

### 5. Run Migrations

If the connection is successful, run the migrations:

```bash
php artisan migrate --force
```

## Common Issues and Solutions

### Access Denied Error

**Error**: `Access denied for user 'root'@'localhost'`

**Solutions**:
1. Check if MySQL is running: `mysql -u root -p`
2. Verify the password in `.env` file
3. Create a new database user as shown above
4. Check MySQL user permissions

### Connection Refused

**Error**: `Connection refused`

**Solutions**:
1. Ensure MySQL server is running
2. Check if MySQL is listening on the correct port (3306)
3. Verify the host in `.env` file

### Database Not Found

**Error**: `Unknown database 'hospital_management'`

**Solutions**:
1. Create the database as shown in step 1
2. Check the database name in `.env` file

## XAMPP Users

If you're using XAMPP on Windows:

1. Start Apache and MySQL from XAMPP Control Panel
2. Access phpMyAdmin at `http://localhost/phpmyadmin`
3. Create database `hospital_management`
4. Default credentials are usually:
   - Username: `root`
   - Password: (empty)

## Shared Hosting

For shared hosting:

1. Create database through hosting control panel (cPanel, Plesk, etc.)
2. Note the database name, username, and password provided
3. Update `.env` file with hosting database credentials
4. Upload files and run migrations

## Migration Details

The application will create the following tables:

- `users` - Laravel authentication
- `hospitals` - Hospital information
- `doctors` - Doctor profiles
- `patients` - Patient records
- `appointments` - Appointment scheduling
- `billings` - Billing and payments
- `pharmacies` - Medicine inventory
- `lab_tests` - Laboratory test records
- `leads` - Marketing leads

All tables include:
- Primary keys (id)
- Foreign key relationships
- Timestamps (created_at, updated_at)
- Soft deletes (deleted_at)

## Next Steps

After successful migration:

1. Clear configuration cache: `php artisan config:cache`
2. Create an admin user: `php artisan tinker` then run user creation commands
3. Test the application by accessing it in your browser

## Troubleshooting Commands

```bash
# Check Laravel database configuration
php artisan tinker
>>> config('database.default')
>>> config('database.connections.mysql')

# Test database connection manually
php artisan tinker
>>> DB::connection()->getPdo()

# Clear caches
php artisan config:clear
php artisan cache:clear
```
