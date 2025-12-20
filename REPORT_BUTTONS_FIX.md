# Admin Panel Report Section Buttons Fix

## Issue
The "Download Excel Report" and "Backup Database" buttons in the admin panel report section were not working because they were pointing to a non-existent file `admin_export_fixed.php`.

## Root Cause
The buttons had incorrect href attributes pointing to `admin_export_fixed.php` instead of the correct `admin_export.php` file that actually exists and handles both user reports and database backups.

## Solution Implemented
Updated the href attributes in the admin-reports.php file to point to the correct `admin_export.php` file.

## Specific Changes Made

### 1. admin-reports.php
- Changed `href="admin_export_fixed.php?type=users"` to `href="admin_export.php?type=users"` for the Download Excel Report button
- Changed `href="admin_export_fixed.php?type=backup"` to `href="admin_export.php?type=backup"` for the Backup Database button

## Files Modified
- `admin-reports.php` - Fixed button href attributes

## Verification
- No syntax errors detected in modified file
- Buttons now point to the correct existing file
- Both user reports and database backup functionality should work correctly

## Expected Behavior
When clicking the buttons:
1. "Download Excel Report" button will generate and download a CSV file with user activity data
2. "Backup Database" button will generate and download a SQL backup file of the database
3. Both buttons will trigger downloads instead of showing 404 errors

## Additional Notes
The `admin_export.php` file properly handles both:
- User activity reports (type=users) - generates CSV files
- Database backups (type=backup) - generates SQL files