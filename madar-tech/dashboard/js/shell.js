async function dashboardRequest(url, options = {}) {
  const response = await fetch(url, { credentials: 'same-origin', ...options });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || `Request failed (${response.status}).`);
  return result;
}

document.getElementById('logout-button')?.addEventListener('click', async event => {
  const button = event.currentTarget;
  button.disabled = true;
  try {
    const auth = await dashboardRequest('../php/api-auth.php');
    if (!auth.authenticated || !auth.csrfToken) {
      window.location.replace('../authentication/login.html');
      return;
    }
    await dashboardRequest('../php/api-auth.php', {
      method: 'DELETE',
      headers: { 'X-CSRF-Token': auth.csrfToken }
    });
    window.location.replace('../authentication/login.html');
  } catch (error) {
    console.error('Could not log out:', error);
    const message = document.getElementById('shell-error');
    if (message) {
      message.textContent = getTranslation('logout_failed');
      message.hidden = false;
    } else {
      window.alert(getTranslation('logout_failed'));
    }
    button.disabled = false;
  }
});
