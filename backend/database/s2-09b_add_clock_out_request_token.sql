-- S2-09B: remember which request_token closed a session, so a retried clock-out is safe.
-- Kept separate from attendance.request_token so that value is never overwritten.
-- Run once, as an admin user, after s2-09b_add_duration_seconds.sql.
USE attendance_db;

ALTER TABLE attendance
  ADD COLUMN request_token VARCHAR(64) NULL AFTER clock_out,
  ADD CONSTRAINT uq_attendance_request_token UNIQUE (request_token),
  ADD COLUMN clock_out_request_token VARCHAR(64) NULL AFTER duration_seconds,
  ADD CONSTRAINT uq_attendance_clock_out_request_token UNIQUE (clock_out_request_token);