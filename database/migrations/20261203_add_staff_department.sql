-- Safe to run more than once: adds staff.department only if it is missing.
-- Existing staff keep NULL until their department is assigned.
USE attendance_db;

SET @has_department := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'staff' AND COLUMN_NAME = 'department'
);
SET @ddl := IF(@has_department = 0,
  'ALTER TABLE staff ADD COLUMN department VARCHAR(100) NULL AFTER email',
  'SELECT 1');
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
