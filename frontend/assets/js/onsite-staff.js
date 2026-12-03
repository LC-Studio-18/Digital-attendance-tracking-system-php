
document.addEventListener('DOMContentLoaded', () => {

    // API URL
    const API_URL = '../backend/api/staff-onsite.php';

    // HTML elements
    const staffBody = document.getElementById('onsiteStaffBody');
    const onsiteCount = document.getElementById('onsiteCount');
    const onsiteMessage = document.getElementById('onsiteMessage');
    const refreshButton = document.getElementById('refreshOnsite');

    // Make sure the required HTML elements exist.
    if (!staffBody || !onsiteCount || !onsiteMessage) {
        console.error('Onsite staff HTML elements could not be found.');
        return;
    }

    // Prevent HTML from being interpreted as markup.
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];
        });
    }

    // Display the clock-in date and time.
    function formatClockIn(dateTime) {
        if (!dateTime) {
            return 'Unknown';
        }

        // The API returns SAST in YYYY-MM-DD HH:mm:ss format.
        return escapeHTML(dateTime);
    }

    // Display the staff returned by the API.
    function displayStaff(staff) {

        if (!staff || staff.length === 0) {
            staffBody.innerHTML = `
                <tr>
                    <td colspan="6">No staff members are currently onsite.</td>
                </tr>
            `;

            return;
        }

        staffBody.innerHTML = staff.map(person => {

            const previousDayWarning = person.is_previous_day
                ? ' <span class="previous-day-warning">(Previous day)</span>'
                : '';

            return `
                <tr>
                    <td>${escapeHTML(person.name)}</td>
                    <td>${escapeHTML(person.employee_id)}</td>
                    <td>${escapeHTML(person.department)}</td>
                    <td>
                        ${formatClockIn(person.clock_in)}
                        ${previousDayWarning}
                    </td>
                    <td>${escapeHTML(person.time_onsite)}</td>
                    <td>
                        <span class="status-present">
                            ${escapeHTML(person.status)}
                        </span>
                    </td>
                </tr>
            `;

        }).join('');
    }

    // Retrieve onsite staff from the PHP API.
    async function fetchOnsiteStaff() {

        onsiteMessage.textContent = 'Loading staff...';

        try {

            const response = await fetch(API_URL, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to retrieve onsite staff.'
                );
            }

            // Update the total onsite count.
            onsiteCount.textContent = result.total_count;

            // Display the staff in the table.
            displayStaff(result.data);

            onsiteMessage.textContent = 'Staff information updated successfully.';

        } catch (error) {

            console.error('Onsite staff API error:', error);

            onsiteMessage.textContent = error.message;

            staffBody.innerHTML = `
                <tr>
                    <td colspan="6">
                        Unable to load staff information.
                    </td>
                </tr>
            `;
        }
    }

    // Refresh the information when the button is clicked.
    if (refreshButton) {
        refreshButton.addEventListener('click', fetchOnsiteStaff);
    }

    // Load staff as soon as the page opens.
    fetchOnsiteStaff();

    // Refresh automatically every 60 seconds.
    setInterval(fetchOnsiteStaff, 60000);

});
