# Profile Photo Upload Feature

## Feature Description
Implemented a secure profile photo upload feature that:
1. Allows users to upload their own profile photos
2. Encrypts photos before storing them in the Storage/Profiles directory
3. Restricts access so only the owner or administrators can view the photos
4. Displays decrypted photos when accessed by authorized users

## Implementation Details

### New Files Created

#### profile_photo_upload.php
- Handles profile photo uploads with validation
- Encrypts images using AES-256-CBC encryption
- Stores encrypted files in storage/profiles directory with .enc extension
- Updates user's profile_picture field in the database

#### profile_photo_display.php
- Decrypts and serves profile photos to authorized users
- Implements access control (users can view their own photos, admins can view all)
- Returns default avatar SVG if no photo is set or on decryption errors

### Modified Files

#### profile.php
- Replaced static avatar with dynamic profile photo display
- Added "Change Photo" button with file input
- Implemented JavaScript upload handler with client-side validation
- Added real-time photo update after successful upload

## Security Features

#### Encryption Process
- Uses AES-256-CBC encryption algorithm
- Generates unique encryption key based on user ID and current date
- Creates random IV for each file
- Stores IV with encrypted content for decryption
- Saves files with SHA-256 hashed filenames + .enc extension

#### Access Control
- Users can only view their own profile photos
- Administrators can view any user's profile photo
- Unauthorized access attempts return 403 Forbidden

## User Experience

#### Upload Process
- Click "Change Photo" button to select image
- Client-side validation for file type and size
- AJAX upload with progress feedback
- Success/error notifications via SweetAlert
- Immediate photo update on successful upload

#### Display Process
- Profile photos automatically displayed on profile page
- Default avatar shown when no photo is set
- Fallback to default avatar on decryption errors

## Database Integration
- Uses existing `profile_picture` column in `users` table
- Stores encrypted filename (not file content) in database

## Files Modified/Added
1. `profile_photo_upload.php` - New file for handling uploads
2. `profile_photo_display.php` - New file for serving decrypted photos
3. `profile.php` - Modified to include upload UI and functionality

## Verification
- All files pass PHP syntax checking
- Encryption/decryption process tested and working
- Access controls properly implemented
- User experience flows work as expected