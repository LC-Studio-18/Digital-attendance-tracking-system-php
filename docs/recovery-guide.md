# If Something Breaks (Recovery Guide)

Follow these numbered steps if the application or database has a problem.

1. **Check the friendly error page first:** Confirm whether users are seeing the friendly error message (`Something went wrong. Please try again.`), a `404` page, or a `403` page rather than raw system or database details.
2. **Check `health.php` after deployment or during an outage:** Open `frontend/health.php` to see if the app returns `OK` (`200`) or `Not OK` (`503`) without exposing private details.
3. **Find the error details in the logs:** Check custom PHP logs stored outside `public_html` (such as `/usr/home/your_FTP_user/...` or `backend/logs/` locally), as well as Xneelo's `www_logs` folder and recent error/mail logs in the Xneelo Control Panel, for the date, time, page/script, and error message—never look for passwords or session IDs in logs.
4. **Check email alerts:** Check the configured admin alert inbox for serious error notifications (grouped with a 15-minute gap and occurrence count). On Xneelo, authenticated SMTP (e.g., PHPMailer via `smtp.yourdomain.co.za` on port `465` SSL with a real Xneelo mailbox) is recommended to reduce spam filtering, while `mail()` with a hosted domain `From` address can be used for simple setups.
5. **If the database is down:** Verify the MySQL service is running and that `config/credentials.php` has valid host, port, database name, and user settings, then re-check `frontend/health.php`.
6. **If database data needs to be restored:** Follow the numbered backup restore steps in **S2-27** (`backend/scripts/backup-db.php` / S2-27 documentation) rather than duplicating restore instructions here.
