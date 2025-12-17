# Employee Progress System - Setup Instructions

## Database Setup

1. The system now uses a local MySQL database named `employee_progress_system`
2. Database credentials in `config.php`:
   - Host: localhost
   - Username: root
   - Password: (empty)
   - Database: employee_progress_system

## Default Users

The system comes with three default users for testing:

1. **Administrator**
   - Username: admin
   - Password: admin123
   - Access: Admin Dashboard

2. **Supervisor**
   - Username: supervisor
   - Password: sup123
   - Access: Supervisor Dashboard

3. **Employee**
   - Username: employee
   - Password: emp123
   - Access: Employee Dashboard

## Key Features Implemented

### 1. Database Structure
- Created all necessary tables: users, roles, user_statuses, tasks, system_settings, competency_evaluations, support_messages
- Added foreign key relationships between tables
- Populated with default data for testing

### 2. Authentication System
- Fixed login form to use database authentication instead of hardcoded credentials
- Implemented two-factor authentication flow (verification code)
- Added development mode bypass for email verification
- Remember me functionality

### 3. Real-time Data
- Dashboard statistics update every 3 seconds
- Role-based data display (admin, supervisor, employee)
- Proper session management

## How to Test the System

1. Make sure Apache and MySQL services are running in XAMPP
2. Navigate to http://localhost/AG/login.php
3. Use one of the default user accounts to log in
4. The system will automatically redirect to the appropriate dashboard

## Troubleshooting

### If you can't log in:
1. Verify MySQL service is running
2. Check that the database `employee_progress_system` exists
3. Confirm the default users were created (check users table)

### If real-time data isn't loading:
1. Check browser console for JavaScript errors
2. Verify Apache can connect to MySQL
3. Ensure all PHP files have proper permissions

## Customization

To customize the database credentials:
1. Edit `config.php`
2. Update the DB_HOST, DB_USERNAME, DB_PASSWORD, and DB_NAME constants
3. Restart Apache service

## Development Notes

- The system is configured for development mode by default
- Email verification is bypassed in development mode
- To enable production mode, change APP_ENV to 'production' in config.php
- In production mode, a working SMTP configuration is required in email_sender.php