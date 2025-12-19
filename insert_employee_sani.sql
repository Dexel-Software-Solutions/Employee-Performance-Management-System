-- SQL insert query for employee user "sani" 
-- Username: sani
-- Password: sani123

INSERT INTO users (
    role_id, 
    status_id, 
    username, 
    email, 
    password_hash, 
    first_name, 
    last_name, 
    nic, 
    ministry, 
    department, 
    whatsapp_number, 
    other_number, 
    profile_picture, 
    last_login_time, 
    verification_code, 
    verification_expires_at, 
    created_at, 
    updated_at
) VALUES (
    3,  -- role_id (3 = Employee)
    1,  -- status_id (1 = Active)
    'sani',  -- username
    'sani@example.com',  -- email (using a placeholder)
    '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC',  -- password_hash (correct hash for "sani123")
    'Sani',  -- first_name
    'Employee',  -- last_name
    NULL,  -- nic
    NULL,  -- ministry
    NULL,  -- department
    NULL,  -- whatsapp_number
    NULL,  -- other_number
    NULL,  -- profile_picture
    NULL,  -- last_login_time
    NULL,  -- verification_code
    NULL,  -- verification_expires_at
    NOW(),  -- created_at
    NOW()   -- updated_at
);

-- Note: The password_hash field contains the correct bcrypt hash for password "sani123"