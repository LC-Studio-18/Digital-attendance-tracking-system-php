# Team 4 QA audit evidence

Commit and remote team4: bae38aa0e9f33384d082c0bbf7de231b340e905b. PHP 8.2.12; MySQL 8.0.46; localhost port 8000, database port 3307. Three dummy accounts and four specified attendance rows verified. No browser automation succeeded. See test-results.json for grouped results.

## Totals

{"PASS":14,"FAIL":7,"BLOCKED":6,"NOT RUN":1}; total 28. Static findings are excluded.

## Runtime findings

Onsite admin GET /backend/api/staff-onsite.php returned 500; database schema lacks departments and staff.department_id. Staff login redirects to admin dashboard, which redirects to login. Failed login feedback absent. Logout redirects to /login.php which returns 404; session invalidated. Directory and add employee routes return 404. Authenticated history ?employee%5B%5D=x emits a PHP warning and path before JSON with HTTP 200. Connection test fails due to wrong require path. No screenshots or network trace were obtained.

## Passing checks

History API returns four records in descending order, total 4, page size 25; name/ID, dates and combined filters matched; invalid dates/pages were rejected. Direct CSV returned four rows, UTF-8 BOM and six headers; date filters and pagination independence were checked. The six existing PHP filter tests passed. Isolated exact-source safeCsvCell test passed 11 sanitization and CSV roundtrip cases; this is not end-to-end formula testing.

## Static findings

History export button is disabled, export-csv.js is empty, and the active attendance-history.js handler references the wrong API path. Dashboard loads dashboard-admin.js with a 30-second refresh; it reads previous_day while the API returns is_previous_day and omits time_onsite. Login lookup omits name fields. test-export-auth.php creates a staff session without normal login; it was not executed. Reset and forgot-password wiring requires developer review; no reset actions were submitted. Session role revalidation is inconsistent. These are static findings unless a runtime finding above says otherwise.

## Integrity

Initial and final HEAD and status match; tracked working tree and index clean. composer.lock SHA256 501A87C433BF269A7B4D1F90FB24C170A8FCE4CAD628233FFB01287062F1FF81; ignored credentials file SHA256 6E6267ABAC88CD8F94BE57FCDC447717EBEE8413A4DF7C7BB62B878423E57AB9 at both checks. Four schema SHOW CREATE TABLE hashes and dummy account/attendance fields matched before and after. Production was not accessed.
