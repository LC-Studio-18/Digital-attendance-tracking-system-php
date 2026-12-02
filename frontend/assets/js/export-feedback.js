
/**
 * S2-18b: Export Attendance Feedback
 * Handles:
 * 1. Loading state
 * 2. No-records message
 * 3. Export failure message
 * 4. Preventing duplicate export clicks
 */

const ExportFeedback = {
    container: null,
    activeButtons: new WeakSet(),
    buttonStates: new WeakMap(),

    init() {
        this.container = document.getElementById('export-feedback');

        if (!this.container) {
            console.warn('Export feedback container not found.');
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

    showError() {
        if (!this.container) return;

        this.container.textContent =
            'Unable to export attendance records. Please try again.';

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

document.addEventListener('DOMContentLoaded', () => {
    ExportFeedback.init();
});
