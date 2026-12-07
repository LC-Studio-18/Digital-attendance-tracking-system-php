# Database Backup & Local Restore Guide

## Overview
- **Backup script:** `backend/scripts/backup-db.php`
- **Backup output directory:** `backend/backups/` (or `BACKUP_DIR` if configured)
- **File naming pattern:** `attendance_YYYY-MM-DD_HHMM.sql.gz`
- **Retention policy:** Keeps the 14 newest backup archives and automatically removes older matching files.
- **Logs & alerts:** Successful runs append a timestamp, file name, and byte size to `backend/logs/backup.log`. Failed runs trigger `sendSeriousAlert()` via `backend/includes/alert.php`.

---

## Prerequisites
- Local MySQL/MariaDB server running (e.g., via XAMPP).
- `mysql` and `gzip`/`gunzip` CLI tools available in your terminal (Git Bash on Windows includes `gunzip`, and XAMPP provides `C:\xampp\mysql\bin\mysql.exe`).
- A **separate test database** (for example, `attendance_restore_test`) so you never overwrite live or active development data during a test restore.

---

## Step-by-Step Local Restore Procedure

### 1. Choose the Backup Archive
Locate the `.sql.gz` file you want to restore inside `backend/backups/`:
```bash
ls -lh backend/backups/attendance_*.sql.gz
```
Pick the target archive (for example, `backend/backups/attendance_2026-12-04_0918.sql.gz`).

### 2. Create a Target Database
In phpMyAdmin (`http://localhost/phpmyadmin`), click **New**, enter a target database name (such as `attendance_restore_test`), and click **Create**.

### 3. Restore the Backup
From the project root in Git Bash, decompress and import the `.sql.gz` file into the target database:
```bash
gunzip -c backend/backups/attendance_2026-12-04_0918.sql.gz | /c/xampp/mysql/bin/mysql.exe -u root attendance_restore_test
```
*(Add `-p` after `-u root` if your MySQL `root` user requires a password.)*

### 4. Verify and Clean Up
Open the target database in phpMyAdmin and confirm the import finished with no errors. When you are done testing, you can drop the test database with:
```sql
DROP DATABASE IF EXISTS attendance_restore_test;
```