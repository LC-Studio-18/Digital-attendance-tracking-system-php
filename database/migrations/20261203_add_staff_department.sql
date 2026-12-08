-- Apply once to an existing attendance_db database before using staff APIs.
-- Existing staff keep NULL until their department is assigned.
USE attendance_db;

ALTER TABLE staff
  ADD COLUMN department VARCHAR(100) NULL AFTER email;
