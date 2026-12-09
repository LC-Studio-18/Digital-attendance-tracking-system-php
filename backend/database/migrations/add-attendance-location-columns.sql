-- Requires 002_qr_clock_in.sql to have been applied first (adds method, qr_code_id).

ALTER TABLE attendance
  ADD COLUMN latitude                      DECIMAL(10, 8) NULL AFTER method,
  ADD COLUMN longitude                     DECIMAL(11, 8) NULL AFTER latitude,
  ADD COLUMN location_accuracy_m           DECIMAL(8, 2)  NULL AFTER longitude,
  ADD COLUMN location_status               ENUM('captured', 'denied', 'unavailable', 'timeout') NULL AFTER location_accuracy_m,
  ADD COLUMN clock_out_latitude            DECIMAL(10, 8) NULL AFTER location_status,
  ADD COLUMN clock_out_longitude           DECIMAL(11, 8) NULL AFTER clock_out_latitude,
  ADD COLUMN clock_out_location_accuracy_m DECIMAL(8, 2)  NULL AFTER clock_out_longitude,
  ADD COLUMN clock_out_location_status     ENUM('captured', 'denied', 'unavailable', 'timeout') NULL AFTER clock_out_location_accuracy_m;

-- Existing rows keep NULL location columns. `method` already defaults to 'MANUAL'.
UPDATE attendance SET method = 'QR' WHERE qr_code_id IS NOT NULL AND method <> 'QR';