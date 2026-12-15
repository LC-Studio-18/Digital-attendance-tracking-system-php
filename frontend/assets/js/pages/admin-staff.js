/**
 * Admin Staff Directory (S2-19a)
 * Integrated with add-employee-modal.php, S2-19c (#staff-directory-table-body),
 * and S2-19b endpoints (csrf-token.php, create-staff.php, deactivate-staff.php).
 */

const USE_MOCK_API = false;

document.addEventListener('DOMContentLoaded', () => {
  const openModalButtons = document.querySelectorAll(
    '#add-employee-btn, [data-add-employee-open]'
  );
  const modal = document.querySelector('#add-employee-modal');
  const form = document.querySelector('#add-employee-form');
  const formMessage = document.querySelector('#add-employee-form-message');
  const submitBtn = document.querySelector('#add-employee-submit');
  const submitSpinner = document.querySelector('#add-employee-spinner');
  const closeModalTriggers = modal ? modal.querySelectorAll('[data-modal-close]') : [];
  const staffTableBody =
    document.querySelector('#staff-directory-table-body') ||
    document.querySelector('#staffTableBody') ||
    document.querySelector('table tbody');
  const deleteModal = document.querySelector('#staff-delete-modal');
  const deleteModalName = document.querySelector('#staff-delete-name');
  const deleteConfirmButton = document.querySelector('[data-delete-confirm]');
  const deleteCancelButton = document.querySelector('[data-delete-cancel]');

  if (!modal || !form) {
    return;
  }

  let lastFocusedElement = null;
  let isSubmitting = false;
  let cachedCsrfToken = '';
  let pendingDelete = null;

  const FIELD_CONFIG = {
    first_name: { inputId: 'first-name', errorId: 'first-name-error' },
    last_name: { inputId: 'last-name', errorId: 'last-name-error' },
    email: { inputId: 'email', errorId: 'email-error' },
    department: { inputId: 'department', errorId: 'department-error' },
    role: { inputId: 'role', errorId: 'role-error' }
  };

  // Resolve API wrappers against the page's frontend base URL.
  function resolveApiUrl(relativePath) {
    return new URL(relativePath, document.baseURI);
  }

  async function fetchCsrfToken(forceRefresh = false) {
    if (!forceRefresh && cachedCsrfToken) {
      return cachedCsrfToken;
    }

    const attrToken =
      form.dataset.csrfToken ||
      form.querySelector('input[name="csrf_token"]')?.value ||
      document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
      '';

    if (!forceRefresh && attrToken) {
      cachedCsrfToken = attrToken;
      return cachedCsrfToken;
    }

    if (USE_MOCK_API) {
      cachedCsrfToken = 'mock-csrf-token';
      return cachedCsrfToken;
    }

    const res = await fetch(resolveApiUrl('api/csrf-token.php'), {
      method: 'GET',
      credentials: 'same-origin',
      headers: { Accept: 'application/json' }
    });

    if (!res.ok) {
      return attrToken;
    }

    const json = await res.json().catch(() => ({}));
    const token =
      json.csrf_token ||
      json.data?.csrf_token ||
      json.token ||
      attrToken ||
      '';

    if (token) {
      cachedCsrfToken = token;
    }
    return cachedCsrfToken;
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

  openModalButtons.forEach((openModalBtn) => {
    openModalBtn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    });
  });

  const openModalFromHash = () => {
    if (window.location.hash === '#add-employee-modal') {
      openModal();
    }
  };

  window.addEventListener('hashchange', openModalFromHash);
  openModalFromHash();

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

  // --- 2. Validation Helpers (TC-04) ---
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
    const role = (document.getElementById('role')?.value || '').trim();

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

    if (!['staff', 'admin'].includes(role)) {
      setFieldError('role', 'Please select a valid account role.');
      isValid = false;
    }

    return {
      isValid,
      payload: {
        first_name: firstName,
        last_name: lastName,
        email,
        department,
        role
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
      'width: 430px',
      'max-width: calc(100vw - 48px)',
      'box-sizing: border-box',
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
    title.style.cssText =
      'font-weight:700;color:#B2ED1D;margin-bottom:4px;overflow-wrap:anywhere;';
    title.textContent = `Employee added: ${fullName}`;

    const hint = document.createElement('div');
    hint.textContent = 'Temporary password (shown once — copy now):';

    const row = document.createElement('div');
    row.style.cssText =
      'margin-top:10px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;background:rgba(255,255,255,0.08);padding:8px 10px;border-radius:6px;min-width:0;';

    const pwText = document.createElement('code');
    pwText.style.cssText =
      'font-size:15px;font-weight:700;color:#FFFFFF;letter-spacing:0.04em;overflow-wrap:anywhere;word-break:break-all;min-width:0;flex:1 1 160px;';
    pwText.textContent = temporaryPassword;

    const btnGroup = document.createElement('div');
    btnGroup.style.cssText = 'display:flex;flex:0 0 auto;gap:6px;';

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

  // --- 5. Directory Refresh & Row Action Controls ---
  function ensureDeactivateButtons() {
    if (!staffTableBody) return;

    staffTableBody.querySelectorAll('tr').forEach((row) => {
      const staffId =
        row.dataset.staffId ||
        row.querySelector('.staff-directory__actions-cell')?.dataset.staffId ||
        '';
      const actionsCell = row.querySelector('.staff-directory__actions-cell');
      if (!staffId || !actionsCell) return;

      const statusText =
        row.dataset.status ||
        row.querySelector('.staff-directory__status')?.textContent.trim().toLowerCase() ||
        '';
      const isInactive =
        statusText === 'inactive' || row.classList.contains('is-inactive');

      let statusBtn = actionsCell.querySelector('[data-staff-status-action]');
      if (!statusBtn) {
        statusBtn = document.createElement('button');
        statusBtn.type = 'button';
        statusBtn.setAttribute('data-staff-status-action', staffId);
        statusBtn.className = 'staff-directory__deactivate-btn';
        actionsCell.appendChild(statusBtn);
      }
      statusBtn.dataset.isActive = String(!isInactive);
      statusBtn.textContent = isInactive ? 'Reactivate' : 'Deactivate';
      statusBtn.setAttribute(
        'aria-label',
        `${isInactive ? 'Reactivate' : 'Deactivate'} staff member`
      );

      let deleteBtn = actionsCell.querySelector('[data-delete-staff-id]');
      if (isInactive) {
        if (!deleteBtn) {
          deleteBtn = document.createElement('button');
          deleteBtn.type = 'button';
          deleteBtn.className = 'staff-directory__delete-btn';
          deleteBtn.setAttribute('data-delete-staff-id', staffId);
          deleteBtn.textContent = 'Delete';
          actionsCell.appendChild(deleteBtn);
        }
      } else if (deleteBtn) {
        deleteBtn.remove();
      }
    });
  }

  async function refreshStaffDirectory() {
    if (!staffTableBody) return;

    if (
      typeof window.refreshStaffDirectory === 'function' &&
      window.refreshStaffDirectory !== refreshStaffDirectory
    ) {
      await window.refreshStaffDirectory();
      ensureDeactivateButtons();
      return;
    }

    if (typeof window.loadStaff === 'function') {
      await window.loadStaff();
      ensureDeactivateButtons();
      return;
    }

    if (USE_MOCK_API) {
      ensureDeactivateButtons();
      return;
    }

    try {
      const res = await fetch(window.location.href, {
        method: 'GET',
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (!res.ok) return;

      const html = await res.text();
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');
      const freshTbody = doc.querySelector('#staff-directory-table-body');
      if (freshTbody && freshTbody.innerHTML.trim()) {
        staffTableBody.innerHTML = freshTbody.innerHTML;
        ensureDeactivateButtons();
      }
    } catch {
      // Keep current table rows if background refresh encounters a transient error
    }
  }

  // --- 6. Create Employee Request (TC-05 / TC-06 / TC-07) ---
  async function sendCreateEmployeeRequest(payload) {
    if (USE_MOCK_API) {
      await new Promise((resolve) => setTimeout(resolve, 350));
      const rand = Math.floor(1000 + Math.random() * 9000);
      return {
        ok: true,
        status: 200,
        data: {
          success: true,
          employee: { id: Date.now(), ...payload, status: 'Active' },
          temporary_password: `LC@${rand}Tmp!`
        }
      };
    }

    const csrfToken = await fetchCsrfToken();
    const response = await fetch(resolveApiUrl('api/create_staff.php'), {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
      },
      body: JSON.stringify({
        ...payload,
        ...(csrfToken ? { csrf_token: csrfToken } : {})
      })
    });

    const data = await response.json().catch(() => ({}));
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
            ? 'Session or CSRF validation failed (403). Refresh and try again.'
            : data.message || `Could not add employee (HTTP ${status}).`;
        setFormMessage(msg);
        showToast(msg, true);
        return;
      }

      const tempPassword = data.temporary_password || data.data?.temporary_password;
      const displayName = `${payload.first_name} ${payload.last_name}`.trim();
      closeModal();
      await refreshStaffDirectory();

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

  // --- 7. Deactivate Staff Action & In-Place Row Update (TC-08 / TC-09 / TC-10) ---
  async function sendStaffStatusRequest(staffId, isActive) {
    const numericId = /^\d+$/.test(String(staffId)) ? Number(staffId) : staffId;

    if (USE_MOCK_API) {
      await new Promise((resolve) => setTimeout(resolve, 300));
      return {
        ok: true,
        status: 200,
        data: { success: true, staff_id: numericId, is_active: isActive }
      };
    }

    const csrfToken = await fetchCsrfToken();
    const response = await fetch(resolveApiUrl('api/deactivate_staff.php'), {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
      },
      body: JSON.stringify({
        staff_id: numericId,
        is_active: isActive,
        ...(csrfToken ? { csrf_token: csrfToken } : {})
      })
    });

    const data = await response.json().catch(() => ({}));
    return { ok: response.ok, status: response.status, data };
  }

  function updateRowStatus(row, btn, isActive) {
    if (!row) return;

    row.dataset.status = isActive ? 'active' : 'inactive';
    row.classList.toggle('is-inactive', !isActive);

    const statusBadge =
      row.querySelector(
        '[data-status-badge], .status-badge, .badge-status, [data-col="status"], .staff-directory__status'
      ) ||
      Array.from(row.querySelectorAll('td, span')).find(
        (el) => ['active', 'inactive'].includes(el.textContent.trim().toLowerCase())
      );

    if (statusBadge) {
      statusBadge.textContent = isActive ? 'Active' : 'Inactive';
      statusBadge.classList.toggle('status-active', isActive);
      statusBadge.classList.toggle('badge-active', isActive);
      statusBadge.classList.toggle('is-active', isActive);
      statusBadge.classList.toggle('status-inactive', !isActive);
      statusBadge.classList.toggle('badge-inactive', !isActive);
      statusBadge.classList.toggle('is-inactive', !isActive);
    }

    if (btn) {
      btn.dataset.isActive = String(isActive);
      btn.textContent = isActive ? 'Deactivate' : 'Reactivate';
      btn.setAttribute(
        'aria-label',
        `${isActive ? 'Deactivate' : 'Reactivate'} staff member`
      );
    }

    ensureDeactivateButtons();
  }

  function closeDeleteModal() {
    if (!deleteModal) return;
    deleteModal.hidden = true;
    pendingDelete = null;
    deleteConfirmButton?.removeAttribute('aria-busy');
    deleteConfirmButton?.removeAttribute('disabled');
  }

  function openDeleteModal(staffId, staffName) {
    if (!deleteModal || !deleteModalName) return;
    pendingDelete = { staffId, staffName };
    deleteModalName.textContent = staffName;
    deleteModal.hidden = false;
    deleteCancelButton?.focus();
  }

  async function sendDeleteStaffRequest(staffId) {
    const csrfToken = await fetchCsrfToken();
    const response = await fetch(resolveApiUrl('api/delete_staff.php'), {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
      },
      body: JSON.stringify({
        staff_id: Number(staffId),
        ...(csrfToken ? { csrf_token: csrfToken } : {})
      })
    });
    const data = await response.json().catch(() => ({}));
    return { ok: response.ok, status: response.status, data };
  }

  ensureDeactivateButtons();
  window.addEventListener('staff-directory:rendered', ensureDeactivateButtons);

  if (staffTableBody) {
    staffTableBody.addEventListener('click', async (e) => {
      const deleteBtn = e.target.closest('[data-delete-staff-id]');
      if (deleteBtn) {
        const row = deleteBtn.closest('tr');
        const staffName =
          row?.querySelector('[data-employee-name], td:first-child')?.textContent.trim() ||
          'this staff member';
        openDeleteModal(deleteBtn.dataset.deleteStaffId, staffName);
        return;
      }

      const btn = e.target.closest('[data-staff-status-action]');
      if (!btn || btn.disabled || btn.dataset.loading === 'true') return;

      const row = btn.closest('tr');
      const staffId =
        btn.getAttribute('data-staff-status-action') ||
        btn.closest('.staff-directory__actions-cell')?.dataset.staffId ||
        row?.dataset.staffId;

      if (!staffId) return;

      const staffName =
        btn.getAttribute('data-employee-name') ||
        row?.querySelector('[data-employee-name], td:first-child')?.textContent.trim() ||
        'this staff member';

      const isActive = btn.dataset.isActive !== 'false';
      const confirmed = window.confirm(
        isActive
          ? `Deactivate ${staffName}? They will no longer be able to access LC Attends.`
          : `Reactivate ${staffName}? They will regain access to LC Attends.`
      );
      if (!confirmed) return;

      const originalText = btn.textContent;
      btn.dataset.loading = 'true';
      btn.disabled = true;
      btn.textContent = isActive ? 'Deactivating...' : 'Reactivating...';

      try {
        const { ok, status, data } = await sendStaffStatusRequest(staffId, !isActive);

        if (!ok || data.success === false) {
          btn.disabled = false;
          btn.textContent = originalText;
          const errMsg =
            status === 403
              ? 'Permission or CSRF validation failed (403).'
              : status === 404
              ? 'Staff member not found (404).'
              : data.message || `Failed to update ${staffName} (HTTP ${status}).`;
          showToast(errMsg, true);
          return;
        }

        updateRowStatus(row, btn, !isActive);
        await refreshStaffDirectory();
        showToast(`${staffName} is now ${isActive ? 'Inactive' : 'Active'}.`);
      } catch {
        btn.disabled = false;
        btn.textContent = originalText;
        showToast(`Network error while updating ${staffName}.`, true);
      } finally {
        delete btn.dataset.loading;
      }
    });
  }

  deleteCancelButton?.addEventListener('click', closeDeleteModal);
  deleteModal?.addEventListener('click', (event) => {
    if (event.target === deleteModal) closeDeleteModal();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && deleteModal && !deleteModal.hidden) {
      closeDeleteModal();
    }
  });
  deleteConfirmButton?.addEventListener('click', async () => {
    if (!pendingDelete || deleteConfirmButton.disabled) return;

    deleteConfirmButton.disabled = true;
    deleteConfirmButton.setAttribute('aria-busy', 'true');

    try {
      const { ok, status, data } = await sendDeleteStaffRequest(pendingDelete.staffId);
      if (!ok || data.success === false) {
        showToast(
          status === 409
            ? data.message || 'This account has attendance history and cannot be deleted.'
            : data.message || `Failed to delete ${pendingDelete.staffName}.`,
          true
        );
        return;
      }

      const row = [...(staffTableBody?.querySelectorAll('tr') || [])].find(
        (candidate) => candidate.dataset.staffId === String(pendingDelete.staffId)
      );
      row?.remove();
      showToast(`${pendingDelete.staffName} was deleted.`);
      closeDeleteModal();
      await refreshStaffDirectory();
    } catch {
      showToast(`Network error while deleting ${pendingDelete.staffName}.`, true);
    } finally {
      deleteConfirmButton.disabled = false;
      deleteConfirmButton.removeAttribute('aria-busy');
    }
  });
});