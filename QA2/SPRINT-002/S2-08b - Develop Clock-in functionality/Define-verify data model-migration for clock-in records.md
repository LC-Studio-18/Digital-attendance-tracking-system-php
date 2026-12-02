# ST-01 – Define/Verify Data Model and Migration for Clock-in Records

## Information

- **Ticket ID:** S2-08B
- **Subtask:** Define/Verify Data Model and Migration for Clock-in Records
- **Assigned developer:** Nonhlanhla Kunene
- **Tester:** Saajidah
- **Current QA status:** Not Started

## Objective

- Verify that the database structure supports recording employee clock-in events.
- Confirm that the required database tables and columns are defined correctly.
- Verify that clock-in records can be associated with the correct employee or authenticated user.
- Check that timestamp fields support reliable storage of clock-in times.
- Confirm that appropriate relationships, constraints and indexes are defined to maintain data integrity.
- Verify that the database migration can be executed successfully without affecting existing attendance data.

## Acceptance Criteria

- [ ] Database model supports storing clock-in attendance records.
- [ ] Required columns for clock-in records are defined.
- [ ] Clock-in records can be associated with the correct employee/user.
- [ ] Timestamp fields support storing the recorded clock-in time.
- [ ] Appropriate primary keys and foreign-key relationships are defined.
- [ ] Relevant database constraints and indexes are implemented where required.
- [ ] Migration creates or updates the required database structure successfully.
- [ ] Existing database functionality and attendance records are not negatively affected by the migration.

## Test Cases

| Test ID | Scenario | Expected Result | Status |
|---|---|---|---|
| TC-01 | Review the proposed clock-in data model. | Database structure contains the necessary fields and relationships for clock-in records. | Not Started |
| TC-02 | Inspect the clock-in record columns. | Required fields, including record identification, user association and timestamp information, are appropriately defined. | Not Started |
| TC-03 | Review primary-key and foreign-key relationships. | Clock-in records are correctly associated with the relevant employee/user records. | Not Started |
| TC-04 | Inspect timestamp field definitions. | Timestamp fields support storing clock-in dates and times in the agreed format. | Not Started |
| TC-05 | Review database constraints and indexes. | Appropriate constraints and indexes support data integrity and efficient record retrieval. | Not Started |
| TC-06 | Execute the database migration. | Migration completes successfully and creates or updates the required database structure. | Not Started |
| TC-07 | Inspect the resulting database structure. | Database tables, columns, relationships and constraints match the approved data model. | Not Started |
| TC-08 | Verify existing database functionality after migration. | Existing attendance tables and records remain intact and unaffected. | Not Started |
| TC-09 | Review migration rollback, if supported. | Migration can be reversed according to the project's migration procedures without unintended data loss. | Not Started |

## Linked Bugs

- [Add bug references here if issues are identified during testing.]

## Testing History

### [Date] – Initial Clock-in Data Model and Migration Review

- **Tester:** [Your name]
- **Test Case IDs:** [TC-01 to TC-09]
- **Branch:** [Developer branch]
- **Commit SHA:** [Commit SHA]
- **Database:** MySQL
- **Environment:** [Operating system, MySQL version and local development environment]
- **Preconditions:** MySQL database and existing attendance tables are available. Proposed clock-in data model and migration files have been provided for review.

#### Steps to Reproduce

1. Open the project in the designated development/testing environment.
2. Locate the database schema or data model definitions for clock-in records.
3. Review the proposed table structure and identify the fields required to store clock-in information.
4. Inspect the primary-key and foreign-key relationships.
5. Verify that clock-in timestamp fields are appropriately defined.
6. Review the database constraints and indexes.
7. Locate the migration file responsible for creating or updating the clock-in database structure.
8. Execute the migration using the project's documented migration procedure.
9. Inspect the resulting database tables and columns using MySQL Workbench or the appropriate database management tool.
10. Compare the resulting database structure against the approved data model.
11. Verify that existing attendance tables and records remain intact.
12. If rollback functionality is supported, review and verify the migration rollback procedure.

#### Expected Result

- Clock-in data model contains the required database fields.
- Each clock-in record can be associated with the correct employee/user.
- Timestamp fields support reliable clock-in time storage.
- Primary-key and foreign-key relationships are correctly defined.
- Relevant database constraints and indexes are present.
- Migration executes successfully without unexpected errors.
- Resulting database structure matches the approved data model.
- Existing attendance records and database functionality remain unaffected.
- Migration rollback behaves as expected, where supported.

#### Actual Result

[Record the actual database structure, migration behaviour and observations after testing.]

#### Result

Not Run

#### Bug Reference

[Add linked bug references if applicable.]

#### Evidence

- [Screenshot of database table structure]
- [Screenshot of column definitions and data types]
- [Screenshot of primary-key and foreign-key relationships]
- [Screenshot of migration execution]
- [Screenshot of resulting database structure]
- [Screenshot of existing attendance records, if relevant]
- [Relevant migration file or commit reference]

#### Notes

- This subtask focuses on database structure and migration, not the complete clock-in API functionality.
- Do not assume that a correctly defined database table proves that clock-in records are being saved successfully.
- Verify database relationships against the existing employee/user tables rather than assuming their column names.
- Confirm that timestamp fields follow the project's agreed timezone and storage conventions.
- Do not assume that duplicate clock-in prevention is fully implemented through database constraints; business validation and concurrency handling are also covered by backend logic.
- If the migration cannot be executed because a required dependency is incomplete, record the subtask as Blocked where appropriate.
- Do not mark database persistence as tested until actual records have been successfully inserted and verified.
- Record any missing fields, incorrect relationships, migration failures or unintended database changes as findings.