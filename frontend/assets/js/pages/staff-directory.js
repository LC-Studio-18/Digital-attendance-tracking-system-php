
/*
 * Staff Directory JavaScript — S2-19c
 *
 * Loads and filters staff records from the S2-19d API, renders the staff table,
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
    const searchInput = document.getElementById('staff-search');
    const departmentFilter = document.getElementById('department-filter');

    // Stop safely if this script is accidentally loaded on another page.
    if (
        !feedback ||
        !tableWrapper ||
        !tableBody ||
        !staffCount ||
        !searchInput ||
        !departmentFilter
    ) {
        return;
    }

    // API endpoint owned by the S2-19d backend task.
    const STAFF_LIST_API = '../backend/api/admin/staff-list.php';

    // Keep mock data disabled. The page must show an error if the API
    // is not available instead of silently displaying fake staff records.
    const USE_MOCK_DATA = false;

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

    function getProfileInitials(member) {
        const initials = [member.first_name, member.last_name]
            .map((name) => safeText(name).trim().charAt(0).toUpperCase())
            .filter(Boolean)
            .join('')
            .slice(0, 2);

        return initials || safeText(member.employee_id).slice(0, 2).toUpperCase() || '??';
    }

    function getProfileColorIndex(member) {
        return Number.isInteger(member.profileColorIndex)
            ? member.profileColorIndex
            : 0;
    }

    function createProfileCell(member, fullName) {
        const cell = document.createElement('td');
        cell.className = 'staff-directory__profile-cell';
        cell.setAttribute('aria-label', `Profile for ${fullName}`);

        const initials = document.createElement('span');
        initials.className =
            `staff-directory__profile-circle staff-directory__profile-circle--${getProfileColorIndex(member)}`;
        initials.setAttribute('aria-hidden', 'true');
        initials.textContent = getProfileInitials(member);

        cell.appendChild(initials);
        return cell;
    }

    let staffRecords = [];

    // Apply the active controls, then render the matching staff records.
    function renderStaff(staff) {
        staffRecords = staff.map((member, index) => ({
            ...member,
            profileColorIndex: index % 8
        }));
        searchInput.disabled = false;
        departmentFilter.disabled = false;
        renderFilteredStaff();
    }

    function renderFilteredStaff() {
        tableBody.replaceChildren();

        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedDepartment = departmentFilter.value.trim().toLowerCase();
        const filteredStaff = staffRecords.filter((member) => {
            const fullName = [
                safeText(member.first_name),
                safeText(member.last_name)
            ].filter(Boolean).join(' ').toLowerCase();
            const employeeId = safeText(member.employee_id).toLowerCase();
            const department = safeText(member.department).trim().toLowerCase();
            const matchesSearch =
                !searchTerm ||
                fullName.includes(searchTerm) ||
                employeeId.includes(searchTerm);
            const matchesDepartment =
                !selectedDepartment || department === selectedDepartment;

            return matchesSearch && matchesDepartment;
        });

        staffCount.textContent = filteredStaff.length === staffRecords.length
            ? `${staffRecords.length} staff member${staffRecords.length === 1 ? '' : 's'}`
            : `${filteredStaff.length} of ${staffRecords.length} staff members`;

        if (staffRecords.length === 0) {
            showFeedback('No staff members were found.', 'empty');
            return;
        }

        if (filteredStaff.length === 0) {
            showFeedback('No staff members match these filters.', 'empty');
            return;
        }

        // Build each row using safe DOM methods.
        filteredStaff.forEach((member) => {
            const row = document.createElement('tr');

            // Preserve the backend staff ID for future S2-19a actions.
            // dataset assignment safely handles the attribute value.
            row.dataset.staffId = safeText(member.id);
            row.dataset.status = safeText(member.status).trim().toLowerCase();

            const fullName = [
                safeText(member.first_name),
                safeText(member.last_name)
            ].filter(Boolean).join(' ');

            row.appendChild(createProfileCell(member, fullName));
            row.appendChild(createCell(member.employee_id));
            row.appendChild(createCell(fullName));
            row.appendChild(createCell(member.email));
            row.appendChild(createCell(member.department));

            const roleCell = document.createElement('td');
            roleCell.appendChild(createLabel(member.role, 'role'));
            row.appendChild(roleCell);

            const statusCell = document.createElement('td');
            statusCell.appendChild(createLabel(member.status, 'status'));
            row.appendChild(statusCell);

            // This cell is reserved for future staff management actions.
            const actionsCell = createCell('', 'staff-directory__actions-cell');
            actionsCell.dataset.staffId = safeText(member.id);
            row.appendChild(actionsCell);

            tableBody.appendChild(row);
        });

        // Display the completed table and refresh row-level actions.
        feedback.hidden = true;
        tableWrapper.hidden = false;
        window.dispatchEvent(new Event('staff-directory:rendered'));
    }

    // Load the staff roster from the backend.
    async function loadStaff() {
        searchInput.disabled = true;
        departmentFilter.disabled = true;
        showFeedback('Loading staff members...', 'loading');
        staffCount.textContent = 'Loading staff members...';

        try {
            let responseData;

            if (USE_MOCK_DATA) {
                // Development-only sample data matching the S2-19d contract.
                responseData = {
                    status: 'success',
                    data: {
                        count: 2,
                        staff: [
                            {
                                id: 1,
                                employee_id: 'EMP001',
                                first_name: 'Sample',
                                last_name: 'Staff',
                                email: 'staff@example.com',
                                department: 'Administration',
                                role: 'staff',
                                status: 'Active'
                            },
                            {
                                id: 2,
                                employee_id: 'EMP002',
                                first_name: 'Sample',
                                last_name: 'Manager',
                                email: 'manager@example.com',
                                department: 'Management',
                                role: 'manager',
                                status: 'Active'
                            }
                        ]
                    }
                };
            } else {
                // Request the current staff list from the S2-19d endpoint.
                const response = await fetch(STAFF_LIST_API, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Read the response even when the HTTP status indicates an error.
                responseData = await response.json();

                if (!response.ok) {
                    const errorMessage =
                        responseData.message ||
                        responseData.error?.message ||
                        'Unable to load the staff list right now.';

                    throw new Error(errorMessage);
                }
            }
 
           
          

            // Validate the expected API response structure.
            if (
                responseData.status !== 'success' ||
                !responseData.data ||
                !Array.isArray(responseData.data.staff) ||
                !Number.isInteger(responseData.data.count) ||
                responseData.data.count !== responseData.data.staff.length
            ) {
                throw new Error(
                    responseData.message ||
                    'The staff list response was not in the expected format.'
                );
            }

            renderStaff(responseData.data.staff);

        } catch (error) {
            // Log technical details for developers without exposing them to users.
            console.error('Staff Directory loading error:', error);

            staffCount.textContent = 'Staff list unavailable';

            showFeedback(
                error.message || 'Unable to load the staff list right now.',
                'error'
            );
        }
    }

    // Expose a refresh hook for future Add Employee integration.
    // The Add Employee form can call this after a successful submission.
    window.refreshStaffDirectory = loadStaff;

    searchInput.addEventListener('input', renderFilteredStaff);
    departmentFilter.addEventListener('change', renderFilteredStaff);

    // Load the staff roster when the page opens.
    loadStaff();
});

