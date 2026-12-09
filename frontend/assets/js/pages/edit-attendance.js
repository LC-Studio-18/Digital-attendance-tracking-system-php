
document.addEventListener('DOMContentLoaded', () => {
    const editForm = document.getElementById('editTimeForm');
    const submitButton = editForm?.querySelector('[type="submit"]');
    const notice = document.querySelector('[data-edit-time-notice]');

    document.addEventListener('click', (event) => {
        const editTrigger = event.target instanceof Element
            ? event.target.closest('[data-edit-time-open]')
            : null;

        if (editTrigger) {
            window.setTimeout(() => {
                if (submitButton) submitButton.disabled = false;
            }, 100);
        }
    });

    ['clockInInput', 'clockOutInput'].forEach((inputId) => {
        document.getElementById(inputId)?.addEventListener('input', () => {
            if (submitButton) submitButton.disabled = false;
        });
    });

    function showNotice(message, isError = true) {
        if (!notice) return;
        notice.textContent = message;
        notice.hidden = false;
        notice.setAttribute('role', isError ? 'alert' : 'status');
    }

    function validDate(value) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
        const date = new Date(value + 'T00:00:00Z');
        return !Number.isNaN(date.valueOf()) && date.toISOString().slice(0, 10) === value;
    }

    function validTime(value) {
        return /^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/.test(value);
    }

    function normalizedTime(value) {
        return value.length === 5 ? value + ':00' : value;
    }

    function notifyDashboardOfCorrection() {
        if (typeof BroadcastChannel !== 'function') return;
        const channel = new BroadcastChannel('lc-attendance-activity');
        channel.postMessage({ type: 'attendance-corrected' });
        channel.close();
    }

    function addDays(value, days) {
        const [year, month, day] = value.split('-').map(Number);
        const date = new Date(Date.UTC(year, month - 1, day + days));
        return date.toISOString().slice(0, 10);
    }

    if (editForm) {
        editForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const recordId = document.getElementById('attendanceId').value;
            const attendanceDate = document.getElementById('attendanceDate').value;
            const oldClockOutDate = document.getElementById('clockOutDate').value;
            const clockInValue = document.getElementById('clockInInput').value;
            const clockOutValue = document.getElementById('clockOutInput').value;
            const reason = document.getElementById('edit-time-reason')?.value.trim() || 'Admin manual edit';

            if (!recordId || !validDate(attendanceDate) || !validTime(clockInValue) ||
                (clockOutValue && !validTime(clockOutValue))) {
                showNotice('Enter valid attendance times before saving.');
                return;
            }

            const clockInTime = normalizedTime(clockInValue);
            const clockOutTime = clockOutValue ? normalizedTime(clockOutValue) : '';
            const newClockIn = attendanceDate + ' ' + clockInTime;
            let clockOutDate = '';
            let newClockOut = '';

            if (clockOutTime) {
                const originalOffset = validDate(oldClockOutDate)
                    ? Math.max(0, Math.round(
                        (Date.parse(oldClockOutDate + 'T00:00:00Z') -
                            Date.parse(attendanceDate + 'T00:00:00Z')) / 86400000
                    ))
                    : 0;
                const inferredOvernight = clockOutTime < clockInTime ? 1 : 0;
                clockOutDate = addDays(attendanceDate, Math.max(originalOffset, inferredOvernight));
                newClockOut = clockOutDate + ' ' + clockOutTime;
            }

            const payload = {
                record_id: recordId,
                new_clock_in: newClockIn,
                new_clock_out: newClockOut,
                reason: reason 
            };

            try {
                submitButton.disabled = true;
                const url = new URL('includes/correct-attendance-bridge.php', document.baseURI);
                if (url.origin !== location.origin || !['https:', 'http:'].includes(url.protocol)) {
                    throw new Error('The attendance correction service is not configured for this site.');
                }

                const csrfResponse = await fetch(new URL('api/csrf-token.php', document.baseURI), {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                    cache: 'no-store'
                });
                const csrfBody = await csrfResponse.json();
                const csrfToken = csrfBody?.data?.csrf_token || csrfBody?.csrf_token;
                if (!csrfToken) throw new Error('Unable to prepare a secure request.');

                const response = await fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    redirect: 'error',
                    cache: 'no-store',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                let result;
                try {
                    result = await response.json();
                } catch {
                    throw new Error('The attendance correction service returned an invalid response.');
                }

                if (!response.ok || result.status !== 'success') {
                    throw new Error(typeof result.message === 'string'
                        ? result.message
                        : 'Attendance could not be corrected.');
                }

                notifyDashboardOfCorrection();

                if (typeof window.EditTime?.applySuccessfulCorrection !== 'function') {
                    throw new Error('Correction saved, but the attendance page could not refresh. Reload the page.');
                }

                await window.EditTime.applySuccessfulCorrection(
                    recordId,
                    clockInTime.slice(0, 5),
                    clockOutTime ? clockOutTime.slice(0, 5) : '',
                    attendanceDate,
                    clockOutDate
                );
            } catch (error) {
                console.error('Attendance correction failed:', error);
                showNotice(error instanceof Error ? error.message : 'Attendance could not be corrected.');
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.style.cursor = 'pointer';
                }
            }
        });
    }
});
