/*
 * Staff Directory JavaScript — S2-19c
 *
 * Loads staff records from the S2-19d API, renders the staff table,
 * and handles loading, empty and error states.
 *
 * All staff-provided values are inserted using textContent rather
 * than HTML strings to prevent cross-site scripting (XSS).
 */

document.addEventListener('DOMContentLoaded', () => {
    // Locate the page elements used to display the staff directory.
    const feedback = document.getElementById('staff-directory-feedback');
    const tableWrapper = document.getElementById('staff-directory-table-wrapper');
    const tableBody = document.getElementById('staff-directory-table-body');
    const staffCount = document.getElementById('staff-count');

    // Stop safely if this script is accidentally loaded on another page.
    if (!feedback || !tableWrapper || !tableBody || !staffCount) {
        return;
    }

    // API endpoint owned by the S2-19d backend task.
    const STAFF_LIST_API = '../backend/api/admin/staff-list.php';

    // Display a feedback message and hide the table.
    function showFeedback(message, state = 'loading') {
        feedback.textContent = message;
        feedback.className = 'staff-directory__feedback';

        if (state === 'error') {
            feedback.classList.add('staff-directory__feedback--error');
        }

        if (state === 'empty') {
            feedback.classList.add('staff-directory__feedback--empty');
        }

        feedback.hidden = false;
        tableWrapper.hidden = true;
    }

    // Convert a value into safe display text.
    function safeText(value) {
        if (value === null || value === undefined) {
            return '';
        }

        return String(value);
    }

    // Create a table cell using textContent, never HTML interpolation.
    function createCell(value, className = '') {
        const cell = document.createElement('td');
        cell.textContent = safeText(value);

        if (className) {
            cell.className = className;
        }

        return cell;
    }

    // Create a styled label for a staff role or account status.
    function createLabel(value, type) {
        const label = document.createElement('span');
        const text = safeText(value);
        const normalizedValue = text.toLowerCase();

        label.textContent = text;

        if (type === 'role') {
            label.className = 'staff-directory__role';
        } else {
            label.className = 'staff-directory__status';

            if (normalizedValue === 'active') {
                label.classList.add('staff-directory__status--active');
            } else {
                label.classList.add('staff-directory__status--inactive');
            }
        }

        return label;
    }

    // Render the staff records returned by the API.
    function renderStaff(staff) {
        // Clear old rows before displaying refreshed data.
        tableBody.replaceChildren();

        // Display the empty state when there are no staff records.
        if (!Array.isArray(staff) || staff.length === 0) {
            staffCount.textContent = '0 staff members';
            showFeedback('No staff members were found.', 'empty');
            return;
        }

        // Build each row using safe DOM methods.
        staff.forEach((member) => {
            const row = document.createElement('tr');

            // Preserve the backend staff ID for future S2-19a actions.
            row.dataset.staffId = safeText(member.id);

            // Display the employee identification number.
            row.appendChild(createCell(member.employee_id));

            // Combine first and last names into one display value.
            const fullName = [
                safeText(member.first_name),
                safeText(member.last_name)
            ].filter(Boolean).join(' ');

            row.appendChild(createCell(fullName));
            row.appendChild(createCell(member.email));
            row.appendChild(createCell(member.department));

            // Display the employee role.
            const roleCell = document.createElement('td');
            roleCell.appendChild(createLabel(member.role, 'role'));
            row.appendChild(roleCell);

            // Display the employee account status.
            const statusCell = document.createElement('td');
            statusCell.appendChild(createLabel(member.status, 'status'));
            row.appendChild(statusCell);

            // Reserve this cell for future S2-19a staff actions.
            const actionsCell = createCell('', 'staff-directory__actions-cell');
            actionsCell.dataset.staffId = safeText(member.id);
            row.appendChild(actionsCell);

            // Add the completed row to the table.
            tableBody.appendChild(row);
        });

        // Update the staff count and display the completed table.
        staffCount.textContent =
            `${staff.length} staff member${staff.length === 1 ? '' : 's'}`;

        feedback.hidden = true;
        tableWrapper.hidden = false;
    }

    // Load the staff roster from the backend.
    async function loadStaff() {
        showFeedback('Loading staff members...', 'loading');
        staffCount.textContent = 'Loading staff members...';

        try {
            // Request the current staff list from the S2-19d endpoint.
            const response = await fetch(STAFF_LIST_API, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            // Read the response even when the HTTP status indicates an error.
            const responseData = await response.json();

            // Handle unsuccessful HTTP responses.
            if (!response.ok) {
                const errorMessage =
                    responseData.message ||
                    responseData.error?.message ||
                    'Unable to load the staff list right now.';

                throw new Error(errorMessage);
            }

            // Support both the direct-array and nested S2-19d response formats.
            // This maintains compatibility while the API contract is confirmed.
            const staffRecords = Array.isArray(responseData.data)
                ? responseData.data
                : responseData.data?.staff;

            // Validate the API response before rendering.
            if (
                responseData.status !== 'success' ||
                !Array.isArray(staffRecords)
            ) {
                throw new Error(
                    responseData.message ||
                    'The staff list response was not in the expected format.'
                );
            }

            // Display the staff records.
            renderStaff(staffRecords);

        } catch (error) {
            // Log technical details for developers without exposing them in the page.
            console.error('Staff Directory loading error:', error);

            staffCount.textContent = 'Staff list unavailable';

            showFeedback(
                error.message || 'Unable to load the staff list right now.',
                'error'
            );
        }
    }

    // Expose a refresh hook for future Add Employee integration.
    window.refreshStaffDirectory = loadStaff;

    // Load the staff roster when the page opens.
    loadStaff();
});
