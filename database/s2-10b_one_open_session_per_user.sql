-- S2-10B: a user can have at most ONE open attendance row (clock_out IS NULL).
-- Run once, as an admin user (the app user has no ALTER permission), AFTER
-- schema.sql and the two s2-09b migrations.
--
-- BEFORE running, check for existing duplicates. This query MUST return zero rows:
--   SELECT staff_id, COUNT(*) AS open_rows
--   FROM attendance
--   WHERE clock_out IS NULL
--   GROUP BY staff_id
--   HAVING COUNT(*) > 1;
USE attendance_db;

ALTER TABLE attendance
  ADD COLUMN open_staff_id INT UNSIGNED
    GENERATED ALWAYS AS (IF(clock_out IS NULL, staff_id, NULL)) VIRTUAL,
  ADD CONSTRAINT uq_attendance_one_open_session UNIQUE (open_staff_id);