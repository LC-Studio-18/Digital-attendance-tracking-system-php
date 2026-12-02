# If Something Breaks (Recovery Guide)

Follow these numbered steps if the application or database has a problem.

1. **Check the friendly error page first:** Confirm whether users are seeing the friendly error message (`Something went wrong. Please try again.`), a `404` page, or a `403` page rather than raw system or database details.
2. **Check `health.php` after deployment or during an outage:** Open `frontend/health.php` to see if the app returns `OK` (`200`) or `Not OK` (`503`) without exposing private details.
3. **Find the error details in the log file:** Check the protected server log directory (`backend/logs/` or the Xneelo log path confirmed for deployment) for the date, time, page/script, and error message—never look for passwords or session IDs in logs.
4. **Check email alerts:** Check the configured admin alert inbox for serious error notifications (grouped with a 15-minute gap and occurrence count).
5. **If the database is down:** Verify the MySQL service is running and that `config/credentials.php` has valid host, port, database name, and user settings, then re-check `frontend/health.php`.
6. **If database data needs to be restored:** Follow the numbered backup restore steps in **S2-27** (`backend/scripts/backup-db.php` / S2-27 documentation) rather than duplicating restore instructions here.
