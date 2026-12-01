const loginForm = document.getElementById('login-form');
const loginError = document.getElementById('login-error');

async function checkLoginStatus() {
  try {
    const response = await fetch('../php/api-auth.php', { credentials: 'same-origin' });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Could not check login status.');
    if (result.authenticated) window.location.replace('../php/index.php');
  } catch (error) {
    console.error('Could not check login status:', error);
    showLoginError('server_error');
  }
}

function showLoginError(key) {
  loginError.dataset.i18n = key;
  loginError.textContent = getTranslation(key);
  loginError.hidden = false;
}

checkLoginStatus();

loginForm.addEventListener('submit', async event => {
  event.preventDefault();
  loginError.hidden = true;

  const email = loginForm.elements.email.value.trim();
  const password = loginForm.elements.password.value;
  const rememberMe = loginForm.elements.rememberMe.checked;

  if (!email || !password) {
    showLoginError('login_fields_required');
    (!email ? loginForm.elements.email : loginForm.elements.password).focus();
    return;
  }

  if (!loginForm.elements.email.validity.valid) {
    showLoginError('login_invalid_email');
    loginForm.elements.email.focus();
    return;
  }

  try {
    const response = await fetch('../php/api-auth.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password, rememberMe })
    });
    const result = await response.json();
    if (!response.ok) {
      showLoginError(response.status === 401 || response.status === 422 ? 'login_error' : 'server_error');
      loginForm.elements.password.value = '';
      loginForm.elements.password.focus();
      return;
    }

    window.location.href = '../php/index.php';
  } catch (error) {
    console.error('Could not sign in:', error);
    showLoginError('server_error');
    loginForm.elements.password.value = '';
    loginForm.elements.password.focus();
  }
});
