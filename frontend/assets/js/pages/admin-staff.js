/**
 * Admin Staff Directory (S2-19a)
 * Aligned with add-employee-modal.php and staff-directory.php hooks:
 * - #add-employee-btn, #add-employee-modal, [data-modal-close]
 * - #add-employee-form (first_name, last_name, email, department)
 * - #first-name-error, #last-name-error, #email-error, #department-error
 * - #add-employee-form-message, #add-employee-submit, #add-employee-spinner
 * - [data-deactivate-id] inside staff table body
 */

const USE_MOCK_API = true;

document.addEventListener('DOMContentLoaded', () => {
  const openModalBtn = document.querySelector('#add-employee-btn');
  const modal = document.querySelector('#add-employee-modal');
  const form = document.querySelector('#add-employee-form');
  const formMessage = document.querySelector('#add-employee-form-message');
  const submitBtn = document.querySelector('#add-employee-submit');
  const submitSpinner = document.querySelector('#add-employee-spinner');
  const closeModalTriggers = modal ? modal.querySelectorAll('[data-modal-close]') : [];
  const staffTableBody =
    document.querySelector('#staffTableBody') ||
    document.querySelector('#staff-table-body') ||
    document.querySelector('table tbody');

  if (!modal || !form) {
    return;
  }

  let lastFocusedElement = null;
  let isSubmitting = false;

  const FIELD_CONFIG = {
    first_name: { inputId: 'first-name', errorId: 'first-name-error' },
    last_name: { inputId: 'last-name', errorId: 'last-name-error' },
    email: { inputId: 'email', errorId: 'email-error' },
    department: { inputId: 'department', errorId: 'department-error' }
  };

  // --- Subdirectory-safe API & CSRF resolution ---
  function getCsrfToken() {
    return (
      form.dataset.csrfToken ||
      form.querySelector('input[name="csrf_token"]')?.value ||
      document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
      ''
    );
  }

  function getCreateEndpoint() {
    return (
      form.dataset.createUrl ||
      form.getAttribute('action') ||
      '../../../backend/api/admin/employees.php'
    );
  }

  function getDeactivateEndpoint(staffId) {
    const base =
      staffTableBody?.dataset.deactivateUrl ||
      form.dataset.deactivateUrl ||
      '../../../backend/api/admin/employees.php';
    const sep = base.includes('?') ? '&' : '?';
    return `${base}${sep}id=${encodeURIComponent(staffId)}`;
  }

  // --- 1. Modal Open / Close ---
  function openModal() {
    lastFocusedElement = document.activeElement;
    clearValidationErrors();

    modal.hidden = false;
    modal.classList.add('is-open');
    document.body.classList.add('modal-open');

    const firstInput = form.querySelector('input:not([type="hidden"]), select');
    if (firstInput) firstInput.focus();
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.hidden = true;
    document.body.classList.remove('modal-open');
    form.reset();
    clearValidationErrors();

    if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  if (openModalBtn) {
    openModalBtn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    });
  }

  closeModalTriggers.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      closeModal();
    });
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) closeModal();
  });

  // --- 2. Field & General Error Helpers (toggles `hidden` attribute) ---
  function setFieldError(fieldName, message) {
    const cfg = FIELD_CONFIG[fieldName];
    if (!cfg) return;

    const input = document.getElementById(cfg.inputId);
    const errorEl = document.getElementById(cfg.errorId);

    if (input) {
      input.classList.add('is-invalid');
      input.setAttribute('aria-invalid', 'true');
    }

    if (errorEl) {
      errorEl.textContent = message;
      errorEl.hidden = false;
    }
  }

  function setFormMessage(message) {
    if (!formMessage) return;
    formMessage.textContent = message;
    formMessage.hidden = false;
  }

  function clearValidationErrors() {
    Object.values(FIELD_CONFIG).forEach(({ inputId, errorId }) => {
      const input = document.getElementById(inputId);
      const errorEl = document.getElementById(errorId);

      if (input) {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');
      }
      if (errorEl) {
        errorEl.textContent = '';
        errorEl.hidden = true;
      }
    });

    if (formMessage) {
      formMessage.textContent = '';
      formMessage.hidden = true;
    }
  }

  function validateEmployeeForm() {
    clearValidationErrors();
    let isValid = true;

    const firstName = (document.getElementById('first-name')?.value || '').trim();
    const lastName = (document.getElementById('last-name')?.value || '').trim();
    const email = (document.getElementById('email')?.value || '').trim();
    const department = (document.getElementById('department')?.value || '').trim();

    if (!firstName) {
      setFieldError('first_name', 'First name is required.');
      isValid = false;
    }

    if (!lastName) {
      setFieldError('last_name', 'Last name is required.');
      isValid = false;
    }

    if (!email) {
      setFieldError('email', 'Email address is required.');
      isValid = false;
    } else if (!email.includes('@') || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      setFieldError('email', 'Please enter a valid email address containing @.');
      isValid = false;
    }

    if (!department) {
      setFieldError('department', 'Please select a department.');
      isValid = false;
    }

    return {
      isValid,
      payload: {
        first_name: firstName,
        last_name: lastName,
        email,
        department
      }
    };
  }

  // --- 3. Submit Button & #add-employee-spinner Loading State (TC-05) ---
  function setSubmitLoading(loading) {
    isSubmitting = loading;
    if (submitBtn) {
      submitBtn.disabled = loading;
      if (loading) {
        submitBtn.setAttribute('aria-busy', 'true');
      } else {
        submitBtn.removeAttribute('aria-busy');
      }
    }
    if (submitSpinner) {
      submitSpinner.hidden = !loading;
    }
  }

  // --- 4. Toast & One-Time Temporary Password UI (TC-06 / TC-07) ---
  function showToast(message, isError = false) {
    const toast = document.createElement('div');
    toast.setAttribute('role', 'status');
    toast.style.cssText = [
      'position: fixed',
      'bottom: 24px',
      'right: 24px',
      'z-index: 9998',
      'max-width: 400px',
      'background: #0E181F',
      'color: #FFFFFF',
      `border-left: 4px solid ${isError ? '#D93025' : '#B2ED1D'}`,
      'border-radius: 8px',
      'padding: 12px 16px',
      'box-shadow: 0 10px 24px rgba(0,0,0,0.25)',
      'font-size: 14px',
      'font-weight: 600'
    ].join(';');
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4500);
  }

  function showOneTimePasswordToast(fullName, temporaryPassword) {
    const existing = document.getElementById('tempPasswordNotice');
    if (existing) existing.remove();

    const notice = document.createElement('div');
    notice.id = 'tempPasswordNotice';
    notice.setAttribute('role', 'status');
    notice.setAttribute('aria-live', 'polite');
    notice.style.cssText = [
      'position: fixed',
      'bottom: 24px',
      'right: 24px',
      'z-index: 9999',
      'max-width: 430px',
      'background: #0E181F',
      'color: #FFFFFF',
      'border-left: 4px solid #B2ED1D',
      'border-radius: 8px',
      'padding: 16px 18px',
      'box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3)',
      'font-size: 14px',
      'line-height: 1.45'
    ].join(';');

    const title = document.createElement('div');
    title.style.cssText = 'font-weight: 700; color: #B2ED1D; margin-bottom: 4px;';
    title.textContent = `Employee added: ${fullName}`;

    const hint = document.createElement('div');
    hint.textContent = 'Temporary password (shown once — copy now):';

    const row = document.createElement('div');
    row.style.cssText =
      'margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;background:rgba(255,255,255,0.08);padding:8px 10px;border-radius:6px;';

    const pwText = document.createElement('code');
    pwText.style.cssText = 'font-size:15px;font-weight:700;color:#FFFFFF;letter-spacing:0.04em;';
    pwText.textContent = temporaryPassword;

    const btnGroup = document.createElement('div');
    btnGroup.style.cssText = 'display:flex;gap:6px;';

    const copyBtn = document.createElement('button');
    copyBtn.type = 'button';
    copyBtn.textContent = 'Copy';
    copyBtn.style.cssText =
      'background:#B2ED1D;color:#0E181F;border:none;border-radius:4px;padding:4px 10px;font-weight:700;font-size:12px;cursor:pointer;';
    copyBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(temporaryPassword);
        copyBtn.textContent = 'Copied';
      } catch {
        copyBtn.textContent = 'Copy failed';
      }
    });

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.textContent = 'Dismiss';
    closeBtn.style.cssText =
      'background:transparent;color:#FFFFFF;border:1px solid rgba(255,255,255,0.3);border-radius:4px;padding:4px 8px;font-size:12px;cursor:pointer;';
    closeBtn.addEventListener('click', () => {
      pwText.textContent = '';
      notice.remove();
    });

    btnGroup.append(copyBtn, closeBtn);
    row.append(pwText, btnGroup);
    notice.append(title, hint, row);
    document.body.appendChild(notice);
  }

  // --- 5. Create Employee Request (TC-05 / TC-06 / TC-07) ---
  async function sendCreateEmployeeRequest(payload) {
    if (USE_MOCK_API) {
      await new Promise((resolve) => setTimeout(resolve, 400));
      const rand = Math.floor(1000 + Math.random() * 9000);
      return {
        ok: true,
        status: 200,
        data: {
          success: true,
          employee: { id: Date.now(), ...payload, status: 'Active' },
          temporary_password: `LC#${rand}Tmp!`
        }
      };
    }

    const csrfToken = getCsrfToken();
    const response = await fetch(getCreateEndpoint(), {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(csrfToken ? { 'X-CSRF-Token': csrfToken } : {})
      },
      body: JSON.stringify({
        ...payload,
        ...(csrfToken ? { csrf_token: csrfToken } : {})
      })
    });

    let data = {};
    try {
      data = await response.json();
    } catch {
      data = {};
    }

    return { ok: response.ok, status: response.status, data };
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (isSubmitting) return;

    const { isValid, payload } = validateEmployeeForm();
    if (!isValid) return;

    setSubmitLoading(true);

    try {
      const { ok, status, data } = await sendCreateEmployeeRequest(payload);

      if (!ok || data.success === false) {
        const msg =
          status === 403
            ? 'Session or CSRF check failed (403). Refresh and try again.'
            : data.message || `Could not create employee (HTTP ${status}).`;
        setFormMessage(msg);
        showToast(msg, true);
        return;
      }

      const tempPassword = data.temporary_password || data.data?.temporary_password;
      const displayName = `${payload.first_name} ${payload.last_name}`.trim();
      closeModal();

      if (tempPassword) {
        showOneTimePasswordToast(displayName, tempPassword);
      } else {
        showToast(`${displayName} was added successfully.`);
      }
    } catch {
      const netMsg = 'Network error while adding employee. Please check your connection.';
      setFormMessage(netMsg);
      showToast(netMsg, true);
    } finally {
      setSubmitLoading(false);
    }
  });

  // --- 6. Row Deactivate Action & In-Place Status Update (TC-08 / TC-09 / TC-10) ---
  async function sendDeactivateRequest(staffId) {
    if (USE_MOCK_API) {
      await new Promise((resolve) => setTimeout(resolve, 350));
      return { ok: true, status: 200, data: { success: true, id: staffId, status: 'Inactive' } };
    }

    const csrfToken = getCsrfToken();
    const response = await fetch(getDeactivateEndpoint(staffId), {
      method: 'PATCH',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(csrfToken ? { 'X-CSRF-Token': csrfToken } : {})
      },
      body: JSON.stringify({
        id: staffId,
        status: 'Inactive',
        ...(csrfToken ? { csrf_token: csrfToken } : {})
      })
    });

    let data = {};
    try {
      data = await response.json();
    } catch {
      data = {};
    }

    return { ok: response.ok, status: response.status, data };
  }

  function updateRowToInactive(row, btn) {
    if (!row) return;

    row.dataset.status = 'inactive';
    row.classList.add('is-inactive');

    const statusBadge =
      row.querySelector('[data-status-badge], .status-badge, .badge-status, [data-col="status"]') ||
      Array.from(row.querySelectorAll('td, span')).find(
        (el) => el.textContent.trim().toLowerCase() === 'active'
      );

    if (statusBadge) {
      statusBadge.textContent = 'Inactive';
      statusBadge.classList.remove('status-active', 'badge-active', 'is-active');
      statusBadge.classList.add('status-inactive', 'badge-inactive', 'is-inactive');
    }

    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Inactive';
      btn.setAttribute('aria-disabled', 'true');
    }
  }

  if (staffTableBody) {
    staffTableBody.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-deactivate-id]');
      if (!btn || btn.disabled || btn.dataset.loading === 'true') return;

      const staffId = btn.getAttribute('data-deactivate-id');
      const row = btn.closest('tr');
      const staffName =
        btn.getAttribute('data-employee-name') ||
        row?.querySelector('[data-employee-name], td:first-child')?.textContent.trim() ||
        'this staff member';

      // Cancel sends zero requests (TC-08)
      const confirmed = window.confirm(
        `Deactivate ${staffName}? They will no longer be able to access LC Attends.`
      );
      if (!confirmed) return;

      const originalText = btn.textContent;
      btn.dataset.loading = 'true';
      btn.disabled = true;
      btn.textContent = 'Deactivating...';

      try {
        const { ok, status, data } = await sendDeactivateRequest(staffId);

        if (!ok || data.success === false) {
          btn.disabled = false;
          btn.textContent = originalText;
          const errMsg =
            status === 403
              ? 'Permission or CSRF error (403) while deactivating.'
              : status === 404
              ? 'Staff record not found (404).'
              : data.message || `Failed to deactivate ${staffName} (HTTP ${status}).`;
          showToast(errMsg, true);
          return;
        }

        updateRowToInactive(row, btn);
        showToast(`${staffName} is now Inactive.`);
      } catch {
        btn.disabled = false;
        btn.textContent = originalText;
        showToast(`Network error while deactivating ${staffName}.`, true);
      } finally {
        delete btn.dataset.loading;
      }
    });
  }
});