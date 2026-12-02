
/**
 * S2-18b: Export Attendance Feedback
 * Handles:
 * 1. Loading state
 * 2. No-records message
 */

const ExportFeedback = {
    container: null,

    init() {
        this.container = document.getElementById('export-feedback');

        if (!this.container) {
            console.warn('Export feedback container not found.');
            return;
        }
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

    hide() {
        if (!this.container) return;

        this.container.hidden = true;
        this.container.textContent = '';
        this.container.className = 'export-feedback';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    ExportFeedback.init();
});
