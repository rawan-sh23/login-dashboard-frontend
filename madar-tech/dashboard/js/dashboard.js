const DEFAULT_CONTENT = {
  heroTitle: 'مساحتك للتعلم، التطور، وصناعة الفرص',
  heroDesc: 'مدار تك مؤسسة تعليمية وتدريبية في خانيونس، نعمل على توفير بيئة تساعد الطالب والخريجين والشباب على تطوير مهاراتهم، واكتساب الخبرات العملية، والانطلاق نحو فرص جديدة.',
  aboutTitle: 'نتعلم اليوم لنصنع فرص الغد',
  aboutDesc: 'مدار تك مؤسسة تعليمية وتدريبية تسعى إلى ربط المعرفة الأكاديمية بالتطبيق العملي، من خلال تقديم برامج تدريبية وأنشطة تعليمية تساعد الشباب على تطوير قدراتهم ومواكبة متطلبات سوق العمل.',
  theme: { oxfordBlue: '#03213D', freshLime: '#D5E159', graphite: '#333333', paleSilver: '#DAD9D9' },
  siteSettings: {
    siteName: 'مدار تك',
    contactEmail: 'madartech1@gmail.com',
    location: 'خانيونس – بجانب المحكمة الشرعية',
    instagramUrl: 'https://www.instagram.com/madar_tech0',
    whatsappNumber: '972598202765'
  },
  services: [
    { icon: 'fa-solid fa-chalkboard-user', title: 'التدريب والتطوير', description: 'برامج تدريبية متخصصة تهدف إلى تطوير المهارات التقنية والمهنية من خلال التعلم والتطبيق.' },
    { icon: 'fa-solid fa-people-group', title: 'مساحات العمل المشتركة', description: 'بيئة مناسبة للطالب والمستقلين وأصحاب المشاريع لإنجاز أعمالهم وتبادل الأفكار.' },
    { icon: 'fa-solid fa-building-columns', title: 'القاعات التدريبية', description: 'قاعات مجهزة لاستضافة الدورات التدريبية والاجتماعات والفعاليات والأنشطة.' },
    { icon: 'fa-solid fa-lightbulb', title: 'الأنشطة التعليمية', description: 'لقاءات ومبادرات تعليمية تساهم في نشر المعرفة وتبادل الخبرات.' }
  ],
  programs: [
    { icon: 'fa-solid fa-code', title: 'Front-End Development', description: 'تعلّم أساسيات تطوير واجهات المواقع الإلكترونية.' },
    { icon: 'fa-solid fa-robot', title: 'Artificial Intelligence', description: 'التعرف على أدوات الذكاء الاصطناعي وتطبيقاتها العملية.' },
    { icon: 'fa-solid fa-laptop-code', title: 'Digital Skills', description: 'تطوير المهارات الرقمية واستخدام الأدوات التقنية.' }
  ]
};

const COLOR_FIELDS = { primary: 'oxfordBlue', accent: 'freshLime', text: 'graphite', bg: 'paleSilver' };
let content = DEFAULT_CONTENT;
let csrfToken = '';
let contentLoaded = false;
const listConfigs = {
  services: { list: document.getElementById('services-list'), empty: document.getElementById('services-empty'), add: document.getElementById('add-service') },
  programs: { list: document.getElementById('programs-list'), empty: document.getElementById('programs-empty'), add: document.getElementById('add-program') }
};

function normalizeContent(saved) {
  const stored = saved && typeof saved === 'object' ? saved : {};
  return {
    ...DEFAULT_CONTENT,
    ...stored,
    theme: { ...DEFAULT_CONTENT.theme, ...(stored.theme || {}) },
    siteSettings: { ...DEFAULT_CONTENT.siteSettings, ...(stored.siteSettings || {}) },
    services: Array.isArray(stored.services) ? stored.services.map(item => ({ icon: 'fa-solid fa-chalkboard-user', ...item })) : DEFAULT_CONTENT.services.map(item => ({ ...item })),
    programs: Array.isArray(stored.programs) ? stored.programs.map(item => ({ icon: 'fa-solid fa-code', ...item })) : DEFAULT_CONTENT.programs.map(item => ({ ...item }))
  };
}

async function apiRequest(url, options = {}) {
  const response = await fetch(url, { credentials: 'same-origin', ...options });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || `Request failed (${response.status}).`);
  return result;
}

async function saveContentToServer() {
  return apiRequest('api-content.php', {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-Token': csrfToken
    },
    body: JSON.stringify(content)
  });
}

async function initializeDashboard() {
  const saveButton = document.getElementById('save-button');
  saveButton.disabled = true;

  try {
    const auth = await apiRequest('api-auth.php');
    if (!auth.authenticated) {
      window.location.replace('../authentication/login.html');
      return;
    }
    csrfToken = auth.csrfToken;
    document.querySelectorAll('[data-manager-only]').forEach(link => {
      link.hidden = auth.role !== 'manager';
    });

    const saved = await apiRequest('api-content.php');
    content = normalizeContent(saved.content);

    if (!saved.initialized) {
      let legacyContent = null;
      try {
        legacyContent = JSON.parse(localStorage.getItem('madar_content') || 'null');
      } catch (error) {
        console.error('Could not read legacy local content:', error);
      }

      if (legacyContent && typeof legacyContent === 'object' && !Array.isArray(legacyContent)) {
        content = normalizeContent(legacyContent);
        await saveContentToServer();
        try {
          localStorage.removeItem('madar_content');
        } catch (error) {
          console.error('Could not clear migrated local content:', error);
        }
      }
    }

    fillFields();
    contentLoaded = true;
    saveButton.disabled = false;
  } catch (error) {
    console.error('Could not load dashboard data:', error);
    showToast(getTranslation('load_failed'));
  }
}

function createField(labelText, fieldName, itemType, index, value, multiline) {
  const wrapper = document.createElement('div');
  wrapper.className = 'field-group';
  const id = `${itemType}-${fieldName}-${index}`;
  const label = document.createElement('label');
  label.htmlFor = id;
  label.dataset.i18n = labelText;
  label.textContent = window.getTranslation ? window.getTranslation(labelText) : labelText;
  const input = document.createElement(multiline ? 'textarea' : 'input');
  input.className = 'form-control';
  input.id = id;
  input.dataset.itemField = fieldName;
  input.dataset.itemType = itemType;
  input.dataset.itemIndex = index;
  if (multiline) {
    input.rows = 2;
  } else {
    input.type = 'text';
  }
  input.value = value || '';
  wrapper.append(label, input);
  return wrapper;
}

function renderList(type) {
  const config = listConfigs[type];
  const items = content[type];
  config.list.replaceChildren();
  config.empty.hidden = items.length > 0;

  items.forEach((item, index) => {
    const row = document.createElement('article');
    row.className = 'editor-item';
    row.append(
      createField(type === 'services' ? 'service_name' : 'program_name', 'title', type, index, item.title, false),
      createField('description', 'description', type, index, item.description, true)
    );
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'delete-button';
    remove.dataset.deleteType = type;
    remove.dataset.deleteIndex = index;
    remove.dataset.i18nAriaLabel = type === 'services' ? 'delete_service' : 'delete_program';
    remove.title = 'حذف';
    const icon = document.createElement('i');
    icon.className = 'fa-solid fa-trash';
    icon.setAttribute('aria-hidden', 'true');
    remove.append(icon);
    row.append(remove);
    config.list.append(row);
  });
  if (window.applyTranslations) window.applyTranslations(getCurrentLang());
}

function fillFields() {
  document.querySelectorAll('[data-content-field]').forEach(field => {
    field.value = content[field.dataset.contentField] || '';
  });
  Object.entries(COLOR_FIELDS).forEach(([inputName, themeKey]) => {
    const input = document.querySelector(`input[name="${inputName}"]`);
    if (input) input.value = content.theme[themeKey] || DEFAULT_CONTENT.theme[themeKey];
  });
  renderList('services');
  renderList('programs');
  previewPalette();
}

function previewPalette() {
  const primary = document.querySelector('input[name="primary"]').value;
  const accent = document.querySelector('input[name="accent"]').value;
  document.documentElement.style.setProperty('--panel-primary', primary);
  document.documentElement.style.setProperty('--panel-accent', accent);
}

async function saveContent() {
  if (!contentLoaded) return;

  document.querySelectorAll('[data-content-field]').forEach(field => {
    content[field.dataset.contentField] = field.value.trim();
  });
  Object.entries(COLOR_FIELDS).forEach(([inputName, themeKey]) => {
    content.theme[themeKey] = document.querySelector(`input[name="${inputName}"]`).value;
  });

  const saveButton = document.getElementById('save-button');
  saveButton.disabled = true;
  try {
    await saveContentToServer();
    showToast(getTranslation('saved_successfully'));
  } catch (error) {
    console.error('Could not save dashboard data:', error);
    showToast(getTranslation('save_failed'));
  } finally {
    saveButton.disabled = false;
  }
}

function showToast(message) {
  document.getElementById('toast-message').textContent = message;
  bootstrap.Toast.getOrCreateInstance(document.getElementById('save-toast'), { delay: 3000 }).show();
}

Object.entries(listConfigs).forEach(([type, config]) => {
  config.add.addEventListener('click', () => {
    const fallbackIcon = type === 'services' ? 'fa-solid fa-chalkboard-user' : 'fa-solid fa-code';
    content[type].push({ icon: fallbackIcon, title: '', description: '' });
    renderList(type);
    config.list.lastElementChild?.querySelector('[data-item-field="title"]')?.focus();
  });

  config.list.addEventListener('input', event => {
    const field = event.target.closest('[data-item-field]');
    if (!field) return;
    const item = content[type][Number(field.dataset.itemIndex)];
    if (item) item[field.dataset.itemField] = field.value;
  });

  config.list.addEventListener('click', event => {
    const button = event.target.closest('[data-delete-type]');
    if (!button) return;
    content[button.dataset.deleteType].splice(Number(button.dataset.deleteIndex), 1);
    renderList(button.dataset.deleteType);
  });
});

document.querySelectorAll('[data-content-field]').forEach(field => field.addEventListener('input', () => {
  content[field.dataset.contentField] = field.value;
}));
document.querySelectorAll('input[type="color"]').forEach(input => input.addEventListener('input', previewPalette));
document.querySelectorAll('.sidebar-link').forEach(link => link.addEventListener('click', () => {
  document.querySelectorAll('.sidebar-link').forEach(item => item.classList.remove('active'));
  link.classList.add('active');
}));
document.getElementById('save-button').addEventListener('click', saveContent);
initializeDashboard();

