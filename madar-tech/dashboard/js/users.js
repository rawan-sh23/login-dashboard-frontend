const usersTable = document.getElementById('users-table-body');
const usersError = document.getElementById('users-error');
const usersEmpty = document.getElementById('users-empty');
const userCreateForm = document.getElementById('user-create-form');
let csrfToken = '';

async function usersApiRequest(url, options = {}) {
  const response = await fetch(url, { credentials: 'same-origin', ...options });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || `Request failed (${response.status}).`);
  return result;
}

function showUsersToast(key) {
  document.getElementById('toast-message').textContent = getTranslation(key);
  bootstrap.Toast.getOrCreateInstance(document.getElementById('save-toast'), { delay: 3000 }).show();
}

function showUsersError(error) {
  console.error('User management request failed:', error);
  usersError.textContent = translateUsersError(error.message);
  usersError.hidden = false;
}

function translateUsersError(message) {
  const knownErrors = {
    'An account with that email already exists.': 'duplicate_email',
    'At least one active manager must remain.': 'last_manager_required',
    'You cannot delete your own account.': 'cannot_delete_self',
    'User not found.': 'user_not_found'
  };
  const key = knownErrors[message];
  return key ? getTranslation(key) : `${getTranslation('user_request_failed')} ${message}`;
}

function createSelect(className, currentValue, values, ariaLabel) {
  const select = document.createElement('select');
  select.className = `form-select ${className}`;
  select.setAttribute('aria-label', ariaLabel);
  values.forEach(([value, translationKey]) => {
    const option = document.createElement('option');
    option.value = value;
    option.dataset.i18n = translationKey;
    option.textContent = getTranslation(translationKey);
    option.selected = value === currentValue;
    select.append(option);
  });
  return select;
}

function renderUsers(users) {
  usersTable.replaceChildren();
  usersEmpty.hidden = users.length > 0;

  users.forEach(user => {
    const row = document.createElement('tr');
    row.dataset.userId = user.id;

    const emailCell = document.createElement('td');
    const email = document.createElement('input');
    email.className = 'form-control';
    email.type = 'email';
    email.value = user.email;
    email.required = true;
    email.autocomplete = 'off';
    email.setAttribute('aria-label', getTranslation('email'));
    emailCell.append(email);

    const passwordCell = document.createElement('td');
    const password = document.createElement('input');
    password.className = 'form-control';
    password.type = 'password';
    password.minLength = 12;
    password.autocomplete = 'new-password';
    password.dataset.i18nPlaceholder = 'password_unchanged';
    password.placeholder = getTranslation(password.dataset.i18nPlaceholder);
    password.setAttribute('aria-label', getTranslation('new_password'));
    passwordCell.append(password);

    const roleCell = document.createElement('td');
    roleCell.append(createSelect('user-role', user.role, [
      ['manager', 'role_manager'],
      ['editor', 'role_editor']
    ], getTranslation('user_role')));

    const statusCell = document.createElement('td');
    statusCell.append(createSelect('user-status', user.status, [
      ['active', 'status_active'],
      ['inactive', 'status_inactive']
    ], getTranslation('user_status')));

    const createdCell = document.createElement('td');
    createdCell.textContent = new Date(user.created_at.replace(' ', 'T') + 'Z').toLocaleDateString(
      getCurrentLang() === 'ar' ? 'ar' : 'en'
    );

    const actionsCell = document.createElement('td');
    const actions = document.createElement('div');
    actions.className = 'user-actions';
    const saveButton = document.createElement('button');
    saveButton.type = 'button';
    saveButton.className = 'btn btn-outline-primary';
    saveButton.dataset.userAction = 'save';
    saveButton.dataset.i18n = 'save_user';
    saveButton.textContent = getTranslation('save_user');
    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'btn btn-outline-danger delete-user';
    deleteButton.dataset.userAction = 'delete';
    deleteButton.dataset.i18n = 'delete_user';
    deleteButton.textContent = getTranslation('delete_user');
    actions.append(saveButton, deleteButton);
    actionsCell.append(actions);

    row.append(emailCell, passwordCell, roleCell, statusCell, createdCell, actionsCell);
    usersTable.append(row);
  });
  if (window.applyTranslations) window.applyTranslations(getCurrentLang());
}

async function loadUsers() {
  usersError.hidden = true;
  const result = await usersApiRequest('../php/api-users.php');
  renderUsers(result.users);
}

async function initializeUsersPage() {
  try {
    const auth = await usersApiRequest('../php/api-auth.php');
    if (!auth.authenticated) {
      window.location.replace('../authentication/login.html');
      return;
    }
    if (auth.role !== 'manager') {
      window.location.replace('index.php');
      return;
    }

    csrfToken = auth.csrfToken;
    document.querySelectorAll('[data-manager-only]').forEach(link => {
      link.hidden = false;
    });
    await loadUsers();
  } catch (error) {
    showUsersError(error);
  }
}

userCreateForm.addEventListener('submit', async event => {
  event.preventDefault();
  const formData = new FormData(userCreateForm);
  const submitButton = userCreateForm.querySelector('button[type="submit"]');
  submitButton.disabled = true;

  try {
    await usersApiRequest('../php/api-users.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken
      },
      body: JSON.stringify({
        email: formData.get('email'),
        password: formData.get('password'),
        role: formData.get('role'),
        status: formData.get('status')
      })
    });
    userCreateForm.reset();
    await loadUsers();
    showUsersToast('user_created');
  } catch (error) {
    showUsersError(error);
  } finally {
    submitButton.disabled = false;
  }
});

usersTable.addEventListener('click', async event => {
  const button = event.target.closest('[data-user-action]');
  if (!button) return;

  const row = button.closest('[data-user-id]');
  const id = Number(row.dataset.userId);
  button.disabled = true;
  try {
    if (button.dataset.userAction === 'delete') {
      if (!window.confirm(getTranslation('confirm_delete_user'))) return;
      await usersApiRequest('../php/api-users.php', {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ id })
      });
      await loadUsers();
      showUsersToast('user_deleted');
      return;
    }

    const email = row.querySelector('input[type="email"]').value.trim();
    const password = row.querySelector('input[type="password"]').value;
    const role = row.querySelector('.user-role').value;
    const status = row.querySelector('.user-status').value;
    await usersApiRequest('../php/api-users.php', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken
      },
      body: JSON.stringify({ id, email, password, role, status })
    });
    await loadUsers();
    showUsersToast('user_updated');
  } catch (error) {
    showUsersError(error);
  } finally {
    button.disabled = false;
  }
});

initializeUsersPage();
