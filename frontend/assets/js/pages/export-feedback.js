
/**
 * S2-18b: Export Attendance Feedback
 *
 * Handles:
 * 1. Loading state
 * 2. No-records message
 * 3. Export error message
 * 4. Preventing duplicate export clicks
 *
 * The actual CSV download is handled by export-csv.js.
 */

const ExportFeedback = {
    container: null,
    activeButtons: new WeakSet(),
    buttonStates: new WeakMap(),

    init() {
        this.container = document.getElementById('exportError');

        if (!this.container) {
            console.warn('Export feedback container not found.');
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

    startExport(button) {
        if (!button || button.disabled || this.activeButtons.has(button)) {
            return false;
        }

        this.buttonStates.set(button, button.disabled);
        this.activeButtons.add(button);

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');

        this.showLoading();

        return true;
    },

    finishExport(button) {
        if (!button || !this.activeButtons.has(button)) return;

        const wasDisabled = this.buttonStates.get(button);

        button.disabled = Boolean(wasDisabled);
        button.removeAttribute('aria-busy');

        this.activeButtons.delete(button);
        this.buttonStates.delete(button);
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
