
document.addEventListener('DOMContentLoaded', () => {
    const editForm = document.getElementById('editTimeForm');

    if (editForm) {
        editForm.addEventListener('submit', async (e) => {
            e.preventDefault(); 

            const recordId = document.getElementById('attendanceId').value;
            const newClockIn = document.getElementById('clockInInput').value;
            const newClockOut = document.getElementById('clockOutInput').value;
            
            // Using Chad's exact ID for the reason field
            const reason = document.getElementById('edit-time-reason')?.value || 'Admin manual edit';

            const payload = {
                record_id: recordId,
                new_clock_in: newClockIn,
                new_clock_out: newClockOut,
                reason: reason 
            };

            try {
                // Using the bridge URL
                const response = await fetch('/includes/correct-attendance-bridge.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.status === 'success') {
                    
                    // Call Chad's callback
                    if (window.EditTime && typeof window.EditTime.applySuccessfulCorrection === 'function') {
                        window.EditTime.applySuccessfulCorrection(recordId, newClockIn, newClockOut, reason);
                    } else {
                        alert("Time updated, but UI failed to refresh.");
                    }
                    
                } else {
                    alert('Error: ' + result.message);
                }

            } catch (error) {
                console.error('Fetch error:', error);
                alert('A network error occurred. Check your connection.');
            }
        });
    }
});
