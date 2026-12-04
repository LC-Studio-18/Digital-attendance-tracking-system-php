# ST-01 - Define/Verify Data Model and Migration for Clock-in Records

## Information
- **Ticket ID:** S2-08B
- **Subtask:** Define/Verify Data Model and Migration for Clock-in Records
- **Assigned developer:** Nonhlanhla Kunene
- **Tester:** Saajidah
- **Current QA status:** Pass (Code Review)

## Objective
- Verify that the database structure and migration support storing clock-in records correctly.
- Ensure that clock-in records are associated with the correct user and contain the required timestamp and attendance information.

## Acceptance Criteria
- [x] A database table or approved data model exists for storing clock-in records.
- [x] Each clock-in record is associated with the correct user through an appropriate user reference.
- [x] The data model contains the required fields for recording clock-in information.
- [x] The clock-in timestamp uses an appropriate date/time data type.
- [x] Appropriate primary keys, foreign keys, and constraints are defined.
- [x] The schema file contains the required instructions to create the clock-in database structure.
- [x] The schema uses IF NOT EXISTS to prevent duplicate table creation when re-run.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the clock-in database table or data model in VS Code. | The required table/model exists and supports storing clock-in records. | Passed |
| TC-02 | Review the database columns and their data types. | Required fields, including the user reference and clock-in timestamp, use appropriate data types. | Passed |
| TC-03 | Review the primary key and user relationship. | Each record has a unique identifier and is associated with the correct user. | Passed |
| TC-04 | Review the database constraints. | Relevant foreign keys and constraints help prevent invalid or unrelated records. | Passed |
| TC-05 | Review the migration file. | The schema file contains the correct instructions to create the clock-in database structure. | Passed |
| TC-06 | Run the migration in the approved local test environment, if permitted. | The migration executes successfully and creates the expected database structure. | Not Run |
| TC-07 | Inspect the database in phpMyAdmin after migration. | The expected table, columns, data types, indexes, and relationships are visible. | Not Run |
| TC-08 | Check whether the migration can be run again safely, where supported. | The base schema uses IF NOT EXISTS to avoid duplicate table creation. | Passed (Code Review) |

## Linked Bugs
- None recorded.
- No database structure issues were identified during the code review.

## Testing History

### Initial QA Review - Pass (Code Review)

- **Tester:** Saajidah
- **Test case ID:** TC-01 to TC-08
- **Branch:** `backend2-feature/s2-08b-validation`
- **Commit SHA / Figma version:** `43096dcefdf41172011820e85f6a74c878bd9d45`
- **Environment:** ZIP project review, VS Code code inspection and database schema review.
- **Preconditions:**
  - The developer's S2-08B work was available in the project ZIP.
  - The database schema and configuration files were accessible.
  - The database structure was reviewed against the project requirements.

#### Steps to Reproduce
1. Open the project in VS Code.
2. Navigate to the database folder.
3. Open `schema.sql`.
4. Locate the `attendance` table definition.
5. Review the table columns and their data types.
6. Check the primary key and the foreign key connecting `staff_id` to the `staff` table.
7. Review the unique constraints, check constraint and indexes.
8. Check that the schema uses `CREATE TABLE IF NOT EXISTS`.
9. Review the database configuration to confirm the application uses the configured MySQL connection.

#### Expected Result
- The clock-in database structure contains the required fields and relationships.
- The primary key, foreign key and database constraints are correctly defined.
- The schema supports safe table creation without creating duplicate structures.

#### Actual Result
- The attendance table was found in `database/schema.sql`.
- The table contains `record_id`, `staff_id`, `clock_in`, `clock_out`, `created_at` and `updated_at`.
- The `staff_id` foreign key correctly references the `staff` table.
- The clock-in timestamp uses DATETIME and is required.
- The primary key, unique constraint, check constraint and indexes are defined.
- The schema uses IF NOT EXISTS for safe table creation.
- Actual migration execution and phpMyAdmin inspection were not performed as part of this ZIP review.

#### Result
- Pass (Code Review).

#### Bug Reference
- None recorded.

#### Evidence
- `database/schema.sql` - Attendance table structure, keys, constraints and indexes.
- `backend/config/database.php` - MySQL database connection configuration.
- `config/credentials.example.php` - Database configuration example.

#### Notes
- The database structure and schema were reviewed directly from the project ZIP.
- The base schema uses IF NOT EXISTS to support safe re-running.
- Migration execution and phpMyAdmin inspection still require local database verification.
- This subtask focuses on the database structure and migration, not on testing whether the clock-in API successfully saves attendance records.