
(() => {
    const dialog = document.querySelector("[data-edit-time-dialog]");
    const form = document.getElementById("editTimeForm");
    const notice = document.querySelector("[data-edit-time-notice]");
    const submitButton = form.querySelector('[type="submit"]');
    const attendanceId = document.getElementById("attendanceId");
    const clockInInput = document.getElementById("clockInInput");
    const clockOutInput = document.getElementById("clockOutInput");
    const staffName = document.querySelector("[data-edit-time-staff-name]");
    const staffId = document.querySelector("[data-edit-time-staff-id]");
    const initials = document.querySelector("[data-edit-time-initials]");
    const currentTime = document.querySelector("[data-edit-time-now]");
    let activeEditTrigger = null;

    function showNotice(message, isError) {
        notice.textContent = message;
        notice.hidden = false;
        notice.setAttribute("role", isError ? "alert" : "status");
    }

    function updateClock() {
        const now = new Date();
        currentTime.dateTime = now.toISOString();
        currentTime.textContent = new Intl.DateTimeFormat(undefined, {
            hour: "2-digit",
            minute: "2-digit",
            hour12: false,
        }).format(now);
    }

    function setEditTimeValues(trigger) {
        attendanceId.value = trigger.dataset.recordId || "";
        const name = trigger.dataset.editTimeStaffName || "Employee";
        const id = trigger.dataset.editTimeStaffId || "";
        const nameParts = name.trim().split(/\s+/).filter(Boolean);

        staffName.textContent = name;
        staffId.textContent = id;
        initials.textContent = nameParts
            .slice(0, 2)
            .map((part) => part[0].toUpperCase())
            .join("");
        clockInInput.value = trigger.dataset.editTimeClockIn || "";
        clockOutInput.value = trigger.dataset.editTimeClockOut || "";
        submitButton.disabled = !attendanceId.value;
        notice.hidden = true;

        if (!attendanceId.value) {
            showNotice("This sample row has no record ID yet, so it cannot be saved.", true);
        }
    }

    window.EditTime = window.EditTime || {};
    window.EditTime.applySuccessfulCorrection = (recordId, newClockIn, newClockOut) => {
        if (!recordId || typeof window.EditTime.updateAttendanceRow !== "function") {
            throw new Error("The attendance UI updater is unavailable or the record ID is missing.");
        }

        window.EditTime.updateAttendanceRow(recordId, newClockIn, newClockOut);
        notice.hidden = true;
        dialog.close();
        const updatedTrigger = Array.from(document.querySelectorAll("[data-edit-time-open][data-record-id]"))
            .find((button) => button.dataset.recordId === String(recordId));
        if (updatedTrigger) {
            updatedTrigger.focus();
        }
        activeEditTrigger = null;
    };

    document.addEventListener("click", (event) => {
        const trigger = event.target instanceof Element
            ? event.target.closest("[data-edit-time-open]")
            : null;

        if (!trigger) {
            return;
        }

        activeEditTrigger = trigger;
        setEditTimeValues(trigger);
        dialog.showModal();
        updateClock();
    });

    document.querySelectorAll("[data-edit-time-close]").forEach((button) => {
        button.addEventListener("click", () => dialog.close());
    });

    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            event.preventDefault();
            dialog.close();
        }
    });

    dialog.addEventListener("close", () => {
        if (activeEditTrigger) {
            activeEditTrigger.focus();
            activeEditTrigger = null;
        }
    });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const recordId = attendanceId.value;
        if (!recordId) {
            showNotice("This sample row has no record ID yet, so it cannot be saved.", true);
            return;
        }

        submitButton.disabled = true;
        notice.hidden = true;

        try {
            const response = await fetch("/api/admin/correct-attendance.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    record_id: recordId,
                    new_clock_in: clockInInput.value,
                    new_clock_out: clockOutInput.value,
                }),
            });
            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error("The corrections API returned an invalid response.");
            }

            if (!response.ok || result.status !== "success") {
                throw new Error(result.message || `The corrections API returned HTTP ${response.status}.`);
            }

            window.EditTime.applySuccessfulCorrection(recordId, clockInInput.value, clockOutInput.value);
        } catch (error) {
            showNotice(error instanceof Error ? error.message : "Could not save the attendance correction.", true);
            submitButton.disabled = false;
        }
    });

    updateClock();
})();