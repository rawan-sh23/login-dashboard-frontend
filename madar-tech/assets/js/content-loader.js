const DEFAULT_CONTENT = {
  heroTitle: 'مساحتك للتعلم، التطور، وصناعة الفرص',
  heroDesc: 'مدار تك مؤسسة تعليمية وتدريبية في خانيونس، نعمل على توفير بيئة تساعد الطالب والخريجين والشباب على تطوير مهاراتهم، واكتساب الخبرات العملية، والانطلاق نحو فرص جديدة.',
  aboutTitle: 'نتعلم اليوم لنصنع فرص الغد',
  aboutDesc: 'مدار تك مؤسسة تعليمية وتدريبية تسعى إلى ربط المعرفة الأكاديمية بالتطبيق العملي، من خلال تقديم برامج تدريبية وأنشطة تعليمية تساعد الشباب على تطوير قدراتهم ومواكبة متطلبات سوق العمل.',
  theme: {
    oxfordBlue: '#03213D',
    freshLime: '#D5E159',
    graphite: '#333333',
    paleSilver: '#DAD9D9'
  },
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

function getContent(savedContent) {
  const saved = savedContent && typeof savedContent === 'object' ? savedContent : {};
  return {
    ...DEFAULT_CONTENT,
    ...saved,
    theme: { ...DEFAULT_CONTENT.theme, ...(saved.theme || {}) },
    siteSettings: { ...DEFAULT_CONTENT.siteSettings, ...(saved.siteSettings || {}) },
    services: Array.isArray(saved.services) ? saved.services : DEFAULT_CONTENT.services,
    programs: Array.isArray(saved.programs) ? saved.programs : DEFAULT_CONTENT.programs
  };
}

function applyTheme(theme) {
  const themeElement = document.getElementById('dynamic-theme');
  if (!themeElement) return;

  const colors = { ...DEFAULT_CONTENT.theme, ...(theme || {}) };
  const declarations = {
    '--oxford-blue': colors.oxfordBlue,
    '--fresh-lime': colors.freshLime,
    '--graphite': colors.graphite,
    '--pale-silver': colors.paleSilver
  };

  themeElement.textContent = `:root { ${Object.entries(declarations)
    .map(([name, value]) => `${name}: ${CSS.supports('color', value) ? value : DEFAULT_CONTENT.theme[{
      '--oxford-blue': 'oxfordBlue',
      '--fresh-lime': 'freshLime',
      '--graphite': 'graphite',
      '--pale-silver': 'paleSilver'
    }[name]]};`)
    .join(' ')} }`;
}

function escapeHTML(value) {
  return String(value ?? '').replace(/[&<>"']/g, character => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  })[character]);
}

function renderServices(services) {
  const container = document.getElementById('services-container');
  if (!container) return;

  container.innerHTML = (Array.isArray(services) ? services : []).map(service => `
    <div class="col-md-6 col-lg-3">
      <article class="service-card">
        <div class="service-icon"><i class="${escapeHTML(service.icon || 'fa-solid fa-chalkboard-user')}"></i></div>
        <h3>${escapeHTML(service.title)}</h3>
        <p>${escapeHTML(service.description)}</p>
      </article>
    </div>
  `).join('');
}

function renderPrograms(programs) {
  const container = document.getElementById('programs-container');
  if (!container) return;

  container.innerHTML = (Array.isArray(programs) ? programs : []).map(program => `
    <div class="col-md-4">
      <article class="program-card">
        <div class="program-icon"><i class="${escapeHTML(program.icon || 'fa-solid fa-code')}"></i></div>
        <h3>${escapeHTML(program.title)}</h3>
        <p>${escapeHTML(program.description)}</p>
        <button class="btn btn-program" data-program="${escapeHTML(program.title)}" data-i18n="know_more">اعرف المزيد</button>
      </article>
    </div>
  `).join('');
}

function applyContent(content) {
  window.madarContent = content;
  applyTheme(content.theme);
  applySiteSettings(content.siteSettings);
  renderServices(content.services);
  renderPrograms(content.programs);

  const textFields = {
    'hero-title': content.heroTitle,
    'hero-desc': content.heroDesc,
    'about-title': content.aboutTitle,
    'about-desc': content.aboutDesc
  };

  Object.entries(textFields).forEach(([id, value]) => {
    const element = document.getElementById(id);
    if (element) element.textContent = value || DEFAULT_CONTENT[{ 
      'hero-title': 'heroTitle',
      'hero-desc': 'heroDesc',
      'about-title': 'aboutTitle',
      'about-desc': 'aboutDesc'
    }[id]];
  });
}

function applySiteSettings(settings) {
  const siteName = settings.siteName || DEFAULT_CONTENT.siteSettings.siteName;
  document.querySelectorAll('[data-site-name]').forEach(element => {
    element.textContent = siteName;
  });
  document.title = `${siteName} | ${document.documentElement.lang === 'en' ? 'Learn, Grow, Create Opportunities' : 'مساحتك للتعلم والتطور'}`;

  const emailLink = document.querySelector('[data-site-email]');
  if (emailLink) {
    emailLink.textContent = settings.contactEmail || '';
    emailLink.href = settings.contactEmail ? `mailto:${settings.contactEmail}` : '';
    emailLink.hidden = !settings.contactEmail;
  }
  const location = document.querySelector('[data-site-location]');
  if (location) location.textContent = settings.location || '';
  const instagramLink = document.querySelector('[data-site-instagram]');
  if (instagramLink) {
    let instagramUrl = '';
    try {
      const parsed = new URL(settings.instagramUrl, window.location.href);
      if (['http:', 'https:'].includes(parsed.protocol)) instagramUrl = parsed.href;
    } catch (error) {
      console.error('Invalid Instagram URL in site settings:', error);
    }
    instagramLink.href = instagramUrl || '#';
    instagramLink.hidden = !instagramUrl;
    if (instagramUrl) {
      instagramLink.textContent = new URL(instagramUrl).pathname.split('/').filter(Boolean).pop() || window.getTranslation?.('instagram') || 'Instagram';
    }
  }
  document.querySelectorAll('[data-site-whatsapp-link]').forEach(link => {
    link.href = settings.whatsappNumber ? `https://wa.me/${settings.whatsappNumber}` : '#';
    link.hidden = !settings.whatsappNumber;
  });
}

document.addEventListener('DOMContentLoaded', async () => {
  try {
    const response = await fetch('dashboard/php/api-content.php');
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || `Request failed (${response.status}).`);
    applyContent(getContent(result.content));
  } catch (error) {
    console.error('Could not load website content:', error);
    applyContent(getContent());
  }
});
