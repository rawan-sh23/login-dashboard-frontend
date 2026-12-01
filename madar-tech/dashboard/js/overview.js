function setOverviewTranslation(element, key) {
  element.dataset.i18n = key;
  element.textContent = getTranslation(key);
}

async function loadOverview() {
  const errorMessage = document.getElementById('overview-error');
  try {
    const auth = await dashboardRequest('../php/api-auth.php');
    if (!auth.authenticated) {
      window.location.replace('../authentication/login.html');
      return;
    }

    const result = await dashboardRequest('../php/api-content.php');
    const content = result.content || {};
    document.getElementById('services-count').textContent = Array.isArray(content.services) ? content.services.length : 0;
    document.getElementById('programs-count').textContent = Array.isArray(content.programs) ? content.programs.length : 0;

    const status = document.getElementById('storage-status');
    status.classList.add('is-connected');
    status.innerHTML = `<i class="fa-solid fa-circle-check" aria-hidden="true"></i><span data-i18n="database_connected">${getTranslation('database_connected')}</span>`;
    setOverviewTranslation(document.getElementById('database-connection'), 'database_connected');
    setOverviewTranslation(
      document.getElementById('published-content'),
      result.initialized ? 'database_saved' : 'default_content_active'
    );
    const lastSaved = document.getElementById('last-saved');
    if (result.updatedAt) {
      lastSaved.removeAttribute('data-i18n');
      lastSaved.textContent = new Date(result.updatedAt.replace(' ', 'T')).toLocaleString(getCurrentLang() === 'ar' ? 'ar' : 'en');
    } else {
      setOverviewTranslation(lastSaved, 'not_saved_yet');
    }
  } catch (error) {
    console.error('Could not load dashboard overview:', error);
    document.getElementById('storage-status').classList.add('is-error');
    document.getElementById('storage-status').innerHTML = `<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><span data-i18n="database_unavailable">${getTranslation('database_unavailable')}</span>`;
    setOverviewTranslation(document.getElementById('database-connection'), 'database_unavailable');
    setOverviewTranslation(document.getElementById('last-saved'), 'unknown_value');
    setOverviewTranslation(document.getElementById('published-content'), 'unknown_value');
    errorMessage.textContent = `${getTranslation('overview_load_error')} ${error.message}`;
    errorMessage.hidden = false;
  }
}

loadOverview();
