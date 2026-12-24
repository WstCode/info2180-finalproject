-- Required administrator account
--   email:    admin@project2.com
--   password: password123
-- The value below is a bcrypt hash in the same $2y$ format that PHP's
-- password_hash() produces, so PHP's password_verify('password123', ...)
-- accepts it. The plain-text password is never stored.
-- Re-running this script will NOT duplicate or overwrite the account.

INSERT INTO Users (firstname, lastname, password, email, Role, created_at)
VALUES (
  'Admin',
  'User',
  '$2y$10$2Y0caG6QFLQYDW8M.70idOUxZXDovJR28zeGig5QxS5EfnNfo9eOe',
  'admin@project2.com',
  'Admin',
  NOW()
) ON DUPLICATE KEY UPDATE email = email;