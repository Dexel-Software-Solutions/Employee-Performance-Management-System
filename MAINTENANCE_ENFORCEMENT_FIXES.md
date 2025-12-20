# Maintenance Mode Enforcement Fixes

## Issue
When maintenance mode was enabled, neither the Supervisor side nor the Employee side went into Maintenance mode. Only the Admin side was properly enforcing maintenance mode.

## Root Cause
The maintenance check was not being performed for Supervisor and Employee users. The maintenance checking logic existed but was not consistently applied across all user roles.

## Solution Implemented
Added maintenance mode enforcement to the session_check.php file, which is used by all protected pages in the application.

## Specific Changes Made

### 1. session_check.php
- Added `require_once 'maintenance_check.php';` to include the maintenance checking functions
- Added maintenance mode check for non-admin users:
  ```php
  // Check maintenance mode (skip for admin users)
  if ($requiredRole !== 1) { // Skip maintenance check for admin users
      checkMaintenance();
  }
  ```

## Why Admin Users Are Excluded
Admin users (role_id = 1) are intentionally excluded from maintenance mode enforcement so they can:
1. Access the admin panel to disable maintenance mode
2. Perform administrative tasks during maintenance
3. Monitor system status during maintenance periods

## Files Modified
- `session_check.php` - Added maintenance mode enforcement for all non-admin users

## Verification
- No syntax errors detected in modified file
- Maintenance mode is now enforced for Supervisor (role_id = 2) and Employee (role_id = 3) users
- Admin users can still access the system to manage maintenance mode
- All protected pages now consistently enforce maintenance mode

## Expected Behavior
When maintenance mode is enabled:
1. Supervisor and Employee users will be redirected to the maintenance page
2. Admin users can still access the admin panel
3. All API calls from non-admin users will be blocked during maintenance
4. Users will see the maintenance message configured in the admin settings