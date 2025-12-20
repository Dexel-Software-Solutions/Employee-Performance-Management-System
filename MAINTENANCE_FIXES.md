# System Administrator Maintenance Function Fixes

## Issues Fixed
1. Improper variable ordering in prepared statements causing undefined variable errors
2. Missing error handling for database table creation
3. Unauthorized access handling for AJAX requests

## Specific Fixes Applied

### 1. maintenance_control.php
- Fixed variable ordering in prepared statements:
  - Moved `$modeKey` and `$modeValue` declarations before `bind_param()` calls
  - Moved `$msgKey` declaration before `bind_param()` call in status action
- Added proper error handling for system_settings table creation
- Improved unauthorized access handling for AJAX requests:
  - Added try/catch block around session check
  - Return JSON error response instead of redirect for AJAX calls

### 2. maintenance_check.php
- Fixed variable ordering in prepared statements:
  - Moved `$settingKey` declarations before `bind_param()` calls in both functions

## Files Modified
- `maintenance_control.php` - Fixed variable ordering, error handling, and AJAX access
- `maintenance_check.php` - Fixed variable ordering in prepared statements

## Verification
- No syntax errors detected in either file
- Variables are now properly declared before use in prepared statements
- AJAX requests will receive proper JSON responses instead of redirects
- Database table creation includes error handling

## Expected Outcome
The system administrator maintenance function should now work correctly:
1. Maintenance mode can be enabled/disabled from the admin settings page
2. Maintenance status is properly checked and displayed
3. AJAX requests receive appropriate JSON responses
4. Database operations execute without undefined variable errors