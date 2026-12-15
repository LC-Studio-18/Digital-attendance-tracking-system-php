<?php

/**
 * Add Employee modal (S2-19a).
 *
 * Markup only. Anela's JavaScript opens and closes it, validates and submits.
 * Rushin's staff-directory.php includes this file and the Add Employee button.
 *
 * Hooks for the JavaScript:
 *   #add-employee-modal        overlay. Starts with the `hidden` attribute;
 *                              remove it to open, add it back to close.
 *   [data-modal-close]         the X button and Cancel button.
 *   #add-employee-form         form. Field names match the backend:
 *                              first_name, last_name, email, department, role.
 *   #<field>-error             one error message element per field.
 *   #add-employee-form-message general (server) error message area.
 *   #add-employee-submit       submit button. Show #add-employee-spinner
 *                              and set `disabled` while the request runs.
 *
 * While the modal is open, add the class `modal-open` to <body> to stop the
 * page behind it from scrolling.
 */

require_once __DIR__ . '/department-options.php';
?>

<div class="modal-overlay" id="add-employee-modal" hidden>
  <div
    class="modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="add-employee-title">

    <header class="modal__header">
      <h2 class="modal__title" id="add-employee-title">Add Employee</h2>

      <button
        type="button"
        class="modal__close"
        data-modal-close
        aria-label="Close Add Employee form">
        <img
          src="assets/images/cancel-icon.svg"
          alt=""
          width="16"
          height="16">
      </button>
    </header>

    <form id="add-employee-form" class="modal__form" method="post" novalidate>

      <p
        class="modal__message"
        id="add-employee-form-message"
        role="alert"
        hidden></p>

      <div class="modal__row">
        <div class="form-field">
          <label class="form-field__label" for="first-name">First Name</label>
          <input
            class="form-field__input"
            type="text"
            id="first-name"
            name="first_name"
            placeholder="E.g John"
            maxlength="50"
            autocomplete="off"
            aria-required="true"
            aria-describedby="first-name-error">
          <p class="form-field__error" id="first-name-error" hidden></p>
        </div>

        <div class="form-field">
          <label class="form-field__label" for="last-name">Last Name</label>
          <input
            class="form-field__input"
            type="text"
            id="last-name"
            name="last_name"
            placeholder="E.g Doe"
            maxlength="50"
            autocomplete="off"
            aria-required="true"
            aria-describedby="last-name-error">
          <p class="form-field__error" id="last-name-error" hidden></p>
        </div>
      </div>

      <div class="form-field">
        <label class="form-field__label" for="email">Email</label>
        <input
          class="form-field__input"
          type="email"
          id="email"
          name="email"
          placeholder="E.g johndoe@gmail.com"
          maxlength="100"
          autocomplete="off"
          aria-required="true"
          aria-describedby="email-error">
        <p class="form-field__error" id="email-error" hidden></p>
      </div>

      <div class="form-field">
        <label class="form-field__label" for="department">Department</label>
        <select
          class="form-field__input department-dropdown-select"
          id="department"
          name="department"
          data-department-dropdown
          data-hide-empty-option
          aria-required="true"
          aria-describedby="department-error">
          <option value="" selected>Select Department</option>
          <?php foreach ($departmentOptions as $department): ?>
            <option value="<?php echo htmlspecialchars($department, ENT_QUOTES, 'UTF-8'); ?>">
              <?php echo htmlspecialchars($department, ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        </select>
        <p class="form-field__error" id="department-error" hidden></p>
      </div>

      <div class="form-field">
        <label class="form-field__label" for="role">Account Role</label>
        <select
          class="form-field__input"
          id="role"
          name="role"
          aria-required="true"
          aria-describedby="role-error">
          <option value="staff" selected>Staff</option>
          <option value="admin">Admin</option>
        </select>
        <p class="form-field__error" id="role-error" hidden></p>
      </div>

      <div class="modal__actions">
        <button type="button" class="modal__btn modal__btn--cancel" data-modal-close>
          Cancel
        </button>

        <button
          type="submit"
          class="modal__btn modal__btn--submit"
          id="add-employee-submit">
          <span
            class="modal__spinner"
            id="add-employee-spinner"
            aria-hidden="true"
            hidden></span>
          <span class="modal__btn-label">Add Employee</span>
        </button>
      </div>

    </form>
  </div>
</div>