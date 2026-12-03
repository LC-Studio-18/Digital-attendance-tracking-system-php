-- Creates the limited MySQL user the PHP app connects with (never use root).
-- Replace CHANGE_ME with a strong private password BEFORE running,
-- and put the same password in config/credentials.php.
-- Do not commit a real password to this file.
CREATE USER IF NOT EXISTS 'admin@test.com'  IDENTIFIED BY 'Admin123!';
CREATE USER IF NOT EXISTS 'attendance_app'@'127.0.0.1' IDENTIFIED BY 'Admin123!';
GRANT SELECT, INSERT, UPDATE ON attendance_db.* TO 'admin@test.com';
GRANT SELECT, INSERT, UPDATE ON attendance_db.* TO 'attendance_app'@'127.0.0.1';
FLUSH PRIVILEGES;