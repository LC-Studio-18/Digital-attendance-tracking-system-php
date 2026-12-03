document.addEventListener('DOMContentLoaded', () => {
  // Set to false once S2-19b backend endpoints are live
  const USE_MOCK_API = true;

  const openModalBtn = document.getElementById('openAddEmployeeModal');
  const modal = document.getElementById('addEmployeeModal');
  const closeModalBtns = document.querySelectorAll('[data-close-modal]');
  const addEmployeeForm = document.getElementById('addEmployeeForm');
  const submitBtn = document.getElementById('submitEmployeeBtn');
  const staffTableBody = document.getElementById('staffTableBody');

  if (!modal || !addEmployeeForm) return;

  // 1. Open and close the "Add Employee" modal
  function openModal() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    const firstInput = addEmployeeForm.querySelector('input');
    if (firstInput) firstInput.focus();
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    addEmployeeForm.reset();
    clearValidationErrors();
  }

  if (openModalBtn) {
    openModalBtn.addEventListener('click', openModal);
  }

  closeModalBtns.forEach((btn) => {
    btn.addEventListener('click', closeModal);
  });

  modal.addEventListener('click', (event) => {
    if (event.target === modal) closeModal();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && modal.classList.contains('is-open')) {
      closeModal();
    }
  });

  // 2. Form validation (prevent submission if required fields are empty or email lacks @)
  function clearValidationErrors() {
    addEmployeeForm.querySelectorAll('.field-error').forEach((el) => el.remove());
    addEmployeeForm.querySelectorAll('.is-invalid').forEach((el) => {
      el.classList.remove('is-invalid');
      el.removeAttribute('aria-invalid');
    });
  }

  function setFieldError(input, message) {
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true');
    const errorEl = document.createElement('span');
    errorEl.className = 'field-error';
    errorEl.style.color = '#d93025';
    errorEl.style.fontSize = '12px';
    errorEl.style.display = 'block';
    errorEl.style.marginTop = '4px';
    errorEl.textContent = message;
    input.insertAdjacentElement('afterend', errorEl);
  }

  function validateForm() {
    clearValidationErrors();
    let isValid = true;

    const firstNameInput = addEmployeeForm.querySelector('[name="first_name"]');
    const lastNameInput = addEmployeeForm.querySelector('[name="last_name"]');
    const emailInput = addEmployeeForm.querySelector('[name="email"]');
    const deptInput = addEmployeeForm.querySelector('[name="department"]');

    if (firstNameInput && !firstNameInput.value.trim()) {
      setFieldError(firstNameInput, 'First name is required.');
      isValid = false;
    }

    if (lastNameInput && !lastNameInput.value.trim()) {
      setFieldError(lastNameInput, 'Last name is required.');
      isValid = false;
    }

    if (emailInput) {
      const emailVal = emailInput.value.trim();
      if (!emailVal || !emailVal.includes('@') || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        setFieldError(emailInput, 'Please enter a valid email address containing @.');
        isValid = false;
      }
    }

    if (deptInput && !deptInput.value.trim()) {
      setFieldError(deptInput, 'Department is required.');
      isValid = false;
    }

    const firstInvalid = addEmployeeForm.querySelector('.is-invalid');
    if (firstInvalid) firstInvalid.focus();

    return isValid;
  }

  // 4. Toast message helper (200 success or error)
  function showToast(message, type = 'success') {
    let container = document.getElementById('toastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastContainer';
      Object.assign(container.style, {
        position: 'fixed',
        bottom: '24px',
        right: '24px',
        zIndex: '9999',
        display: 'flex',
        flexDirection: 'column',
        gap: '8px',
      });
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.setAttribute('role', 'status');
    toast.textContent = message;
    Object.assign(toast.style, {
      padding: '12px 18px',
      borderRadius: '8px',
      fontSize: '14px',
      fontWeight: '600',
      color: type === 'success' ? '#0e181f' : '#ffffff',
      backgroundColor: type === 'success' ? '#b2ed1d' : '#d93025',
      boxShadow: '0 8px 24px rgba(0, 0, 0, 0.25)',
    });

    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
  }

  // 3. Loading spinner + fetch() POST to /api/create_staff.php
  function setButtonLoading(button, isLoading) {
    if (!button) return;
    if (isLoading) {
      button.dataset.originalHtml = button.innerHTML;
      button.disabled = true;
      button.innerHTML =
        '<span class="btn-spinner" aria-hidden="true" style="display:inline-block;width:14px;height:14px;border:2px solid currentColor;border-top-color:transparent;border-radius:50%;animation:spin 0.7s linear infinite;vertical-align:middle;margin-right:8px;"></span>Saving...';
    } else {
      button.disabled = false;
      if (button.dataset.originalHtml) {
        button.innerHTML = button.dataset.originalHtml;
      }
    }
  }

  if (!document.getElementById('spinnerKeyframes')) {
    const style = document.createElement('style');
    style.id = 'spinnerKeyframes';
    style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
    document.head.appendChild(style);
  }

  async function postStaffRequest(url, payload) {
    if (USE_MOCK_API) {
      await new Promise((resolve) => setTimeout(resolve, 600));
      return { status: 200, ok: true, data: { success: true, message: 'Mock response OK' } };
    }

    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    const data = await response.json().catch(() => ({}));
    return { status: response.status, ok: response.ok, data };
  }

  addEmployeeForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (!validateForm()) return;

    const formData = new FormData(addEmployeeForm);
    const payload = {
      first_name: (formData.get('first_name') || '').toString().trim(),
      last_name: (formData.get('last_name') || '').toString().trim(),
      email: (formData.get('email') || '').toString().trim(),
      department: (formData.get('department') || '').toString().trim(),
    };

    setButtonLoading(submitBtn, true);

    try {
      const result = await postStaffRequest('/api/create_staff.php', payload);

      if (result.status === 200) {
        showToast('Staff member added successfully.', 'success');
        closeModal();
      } else {
        showToast(result.data.message || 'Failed to add staff member.', 'error');
      }
    } catch (error) {
      showToast('Network error while adding staff member.', 'error');
    } finally {
      setButtonLoading(submitBtn, false);
    }
  });

  // Deactivate button confirmation ("Are you sure?")
  if (staffTableBody) {
    staffTableBody.addEventListener('click', async (event) => {
      const deactivateBtn = event.target.closest('[data-deactivate-id]');
      if (!deactivateBtn) return;

      const staffId = deactivateBtn.dataset.deactivateId;
      const confirmed = window.confirm('Are you sure?');
      if (!confirmed) return;

      try {
        const result = await postStaffRequest('/api/deactivate_staff.php', { staff_id: staffId });
        if (result.status === 200) {
          showToast('Staff member deactivated.', 'success');
        } else {
          showToast(result.data.message || 'Failed to deactivate staff member.', 'error');
        }
      } catch (error) {
        showToast('Network error while deactivating staff member.', 'error');
      }
    });
  }
});