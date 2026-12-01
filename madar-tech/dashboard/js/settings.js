const settingsForm = document.getElementById('settings-form');
const settingsSaveButton = document.getElementById('settings-save');
const settingsMessage = document.getElementById('settings-message');
const DEFAULT_SITE_SETTINGS = {
  siteName: 'مدار تك',
  contactEmail: 'madartech1@gmail.com',
  location: 'خانيونس – بجانب المحكمة الشرعية',
  instagramUrl: 'https://www.instagram.com/madar_tech0',
  whatsappNumber: '972598202765'
};
let siteContent = null;
let csrfToken = '';

function showSettingsMessage(message, isError = false) {
  settingsMessage.textContent = message;
  settingsMessage.classList.toggle('is-error', isError);
  settingsMessage.hidden = false;
}

async function initializeSettings() {
  settingsSaveButton.disabled = true;
  try {
    const auth = await dashboardRequest('../php/api-auth.php');
    if (!auth.authenticated) {
      window.location.replace('../authentication/login.html');
      return;
    }
    csrfToken = auth.csrfToken;
    const result = await dashboardRequest('../php/api-content.php');
    siteContent = result.content;
    siteContent.siteSettings = { ...DEFAULT_SITE_SETTINGS, ...(siteContent.siteSettings || {}) };
    const values = siteContent.siteSettings;
    Object.entries(values).forEach(([name, value]) => {
      const field = settingsForm.elements.namedItem(name);
      if (field) field.value = value || '';
    });
    settingsSaveButton.disabled = false;
  } catch (error) {
    console.error('Could not load site settings:', error);
    showSettingsMessage(`${getTranslation('settings_load_error')} ${error.message}`, true);
  }
}

settingsForm.addEventListener('submit', async event => {
  event.preventDefault();
  if (!siteContent) return;

  if (!settingsForm.reportValidity()) return;
  const formData = new FormData(settingsForm);
  siteContent.siteSettings = {
    siteName: String(formData.get('siteName')).trim(),
    contactEmail: String(formData.get('contactEmail')).trim(),
    location: String(formData.get('location')).trim(),
    instagramUrl: String(formData.get('instagramUrl')).trim(),
    whatsappNumber: String(formData.get('whatsappNumber')).trim()
  };

  settingsSaveButton.disabled = true;
  settingsMessage.hidden = true;
  try {
    await dashboardRequest('../php/api-content.php', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken
      },
      body: JSON.stringify(siteContent)
    });
    document.getElementById('toast-message').textContent = getTranslation('settings_saved');
    showSettingsMessage(getTranslation('settings_saved'));
    bootstrap.Toast.getOrCreateInstance(document.getElementById('save-toast'), { delay: 3000 }).show();
  } catch (error) {
    console.error('Could not save site settings:', error);
    showSettingsMessage(`${getTranslation('settings_save_error')} ${error.message}`, true);
  } finally {
    settingsSaveButton.disabled = false;
  }
});

initializeSettings();
