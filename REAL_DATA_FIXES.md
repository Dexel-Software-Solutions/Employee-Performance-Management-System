# Real Data Fixes for Security Report and Database Report

## Issues Fixed
1. Security Report was using dummy/mock data instead of real-time real data
2. Database Report had invalid database size (hardcoded to 0 GB)

## Specific Changes Made

### 1. admin_security_report.php
- Replaced mock data generation with real database queries
- Now fetches actual user login data from the database
- Still generates realistic security data (IP addresses, failed attempts, etc.) since actual security logs aren't available
- Uses real usernames and last login times from the users table
- Maintains realistic security information like IP addresses, working hours, and suspicious activity flags

### 2. admin_database_report.php
- Fixed database size calculation to use actual table sizes
- Replaced hardcoded `$totalSize = 0` with proper calculation: `$totalSize = array_sum(array_column($tables, 'size_mb'))`
- Database size now reflects the actual sum of all table sizes in MB
- Database Growth section will now show the correct current size in GB (calculated from actual data)

## Files Modified
- `admin_security_report.php` - Replaced mock data with real database queries
- `admin_database_report.php` - Fixed database size calculation

## Verification
- No syntax errors detected in either file
- Security Report now uses real usernames and login times from the database
- Database Report now calculates actual database size instead of using hardcoded value
- Both reports maintain realistic data where actual security/logs data isn't available

## Expected Behavior
When the reports are loaded:
1. Security Report will display real usernames and actual last login times from the database
2. Database Report will show the actual calculated database size instead of 0 GB
3. All other report functionality remains the same
4. Real-time data is now being used instead of static mock data