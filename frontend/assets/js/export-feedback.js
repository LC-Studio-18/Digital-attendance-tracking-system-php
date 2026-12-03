
/**
 * S2-18b: Export Attendance Feedback
 *
 * Handles:
 * 1. Loading state
 * 2. No-records message
 * 3. Export error message
 *
 * The actual CSV download is handled by export-csv.js.
 */

const ExportFeedback = {
    container: null,

    init() {
        this.container = document.getElementById('exportError');

        if (!this.container) {
            console.warn('Export feedback element not found.');
            return;
        }

        this.container.classList.add('export-feedback');
        this.container.setAttribute('aria-live', 'polite');
        this.container.hidden = true;
    },

    showLoading() {
        if (!this.container) return;

        this.container.textContent = 'Preparing your CSV export...';
        this.container.className = 'export-feedback loading';
        this.container.hidden = false;
    },

    showEmpty() {
        if (!this.container) return;

        this.container.textContent =
            'No attendance records found for the selected filters.';

        this.container.className = 'export-feedback empty';
        this.container.hidden = false;
    },

    showError(message = 'Unable to export attendance records. Please try again.') {
        if (!this.container) return;

        this.container.textContent = message;
        this.container.className = 'export-feedback error';
        this.container.hidden = false;
    },

    hide() {
        if (!this.container) return;

        this.container.hidden = true;
        this.container.textContent = '';
        this.container.className = 'export-feedback';
    }
};

// Allow export-csv.js to access these feedback methods.
window.ExportFeedback = ExportFeedback;

document.addEventListener('DOMContentLoaded', () => {
    ExportFeedback.init();
});
