import {
  validateEmail,
  validatePassword,
  validateLoginForm,
  setFieldError,
} from './validation.js';

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  const emailInput = document.getElementById('email');
  const passwordInput = document.getElementById('password');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');
  const submitBtn = document.getElementById('loginSubmitBtn');
  const togglePasswordBtn = document.getElementById('togglePasswordBtn');
  const offlineBanner = document.getElementById('offlineBanner');

  if (!form || !emailInput || !passwordInput) return;

  const syncNetworkState = () => {
    if (!offlineBanner) return;
    offlineBanner.hidden = navigator.onLine;
  };

  syncNetworkState();
  window.addEventListener('online', syncNetworkState);
  window.addEventListener('offline', syncNetworkState);

  if (togglePasswordBtn) {
    togglePasswordBtn.addEventListener('click', () => {
      const isHidden = passwordInput.type === 'password';
      passwordInput.type = isHidden ? 'text' : 'password';
      togglePasswordBtn.setAttribute(
        'aria-label',
        isHidden ? 'Hide password' : 'Show password'
      );
      togglePasswordBtn.setAttribute('aria-pressed', String(isHidden));
    });
  }

  emailInput.addEventListener('blur', () => {
    setFieldError(emailInput, emailError, validateEmail(emailInput.value));
  });

  emailInput.addEventListener('input', () => {
    if (emailInput.classList.contains('is-invalid')) {
      setFieldError(emailInput, emailError, validateEmail(emailInput.value));
    }
  });

  passwordInput.addEventListener('blur', () => {
    setFieldError(
      passwordInput,
      passwordError,
      validatePassword(passwordInput.value)
    );
  });

  passwordInput.addEventListener('input', () => {
    if (passwordInput.classList.contains('is-invalid')) {
      setFieldError(
        passwordInput,
        passwordError,
        validatePassword(passwordInput.value)
      );
    }
  });

  const restoreButton = () => {
    if (!submitBtn) return;
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<span>Sign in</span><span aria-hidden="true">&rarr;</span>';
  };

  form.addEventListener('submit', (event) => {
    if (!navigator.onLine) {
      event.preventDefault();
      syncNetworkState();
      return;
    }

    const { isValid, errors } = validateLoginForm(
      emailInput.value,
      passwordInput.value
    );

    setFieldError(emailInput, emailError, errors.email);
    setFieldError(passwordInput, passwordError, errors.password);

    if (!isValid) {
      event.preventDefault();
      if (errors.email) {
        emailInput.focus();
      } else {
        passwordInput.focus();
      }
      return;
    }

    event.preventDefault();

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Signing in...';
    }

<<<<<<< HEAD
    fetch('./pages/staff/dashboard.php?api=login', {
=======
    // Relative path: resolves against login.php, so it works whether the
    // site root is the project folder (/frontend/...) or the frontend folder.
    fetch('pages/staff/dashboard.php?api=login', {
>>>>>>> team4
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      credentials: 'same-origin',
      body: JSON.stringify({
        username: emailInput.value.trim(),
        password: passwordInput.value,
      }),
    })
      .then((response) => {
        if (!response.ok) {
          return response.json().catch(() => null).then((body) => {
            throw new Error(
              body && body.message ? body.message : 'Login failed. Please check your details.'
            );
          });
        }
        return response.json().catch(() => ({}));
      })
      .then((payload) => {
        if (payload && payload.success === false) {
          throw new Error(payload.message || 'Login failed. Please check your details.');
        }

        // Successful login sets the PHP session cookie. Send admins to the
        // onsite dashboard and everyone else to the employee dashboard.
        const role = payload && payload.staff ? payload.staff.role : '';
        const destination = role === 'admin'
<<<<<<< HEAD
          ? './dashboard-admin.php'
          : './pages/staff/dashboard.php';
=======
          ? 'dashboard-admin.php'
          : 'pages/staff/dashboard.php';
>>>>>>> team4
        window.location.assign(destination);
      })
      .catch((error) => {
        if (passwordError) {
          passwordError.textContent = error.message || 'Login is not available right now.';
          passwordInput.classList.add('is-invalid');
          passwordInput.setAttribute('aria-invalid', 'true');
        }
        restoreButton();
      });
  });
});