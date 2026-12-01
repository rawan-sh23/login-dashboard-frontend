<?php
require_once __DIR__ . '/guard.php';
$dashboardUser = require_dashboard_page();
$currentPage = 'settings';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#03213D">
  <title data-i18n="settings_title">إعدادات الموقع | مدار تك</title>
  <link id="bootstrap-css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
  <div class="dashboard-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="main-content">
      <header class="topbar">
        <div><p class="eyebrow" data-i18n="admin_area">مساحة الإدارة</p><h1 data-i18n="settings_title">إعدادات الموقع</h1></div>
        <div class="topbar-actions">
          <button type="button" class="btn btn-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
          <button type="button" class="btn btn-theme" data-theme-toggle onclick="toggleTheme()" aria-label="التبديل إلى الوضع الداكن"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
          <button type="submit" class="btn save-button" id="settings-save" form="settings-form" disabled>
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span data-i18n="save_changes">حفظ التغييرات</span>
          </button>
        </div>
      </header>

      <div class="content-column">
        <section class="editor-section">
          <div class="section-heading">
            <span class="section-icon"><i class="fa-solid fa-sliders" aria-hidden="true"></i></span>
            <div><h2 data-i18n="site_settings">بيانات الموقع</h2><p data-i18n="site_settings_desc">تُحفظ هذه البيانات في قاعدة بيانات XAMPP وتظهر في الموقع.</p></div>
          </div>
          <form id="settings-form" class="settings-form">
            <div class="field-group">
              <label for="setting-site-name" data-i18n="site_name">اسم الموقع</label>
              <input class="form-control" id="setting-site-name" name="siteName" type="text" maxlength="120" required>
            </div>
            <div class="field-group">
              <label for="setting-email" data-i18n="site_email">البريد الإلكتروني للتواصل</label>
              <input class="form-control" id="setting-email" name="contactEmail" type="email" maxlength="190">
            </div>
            <div class="field-group">
              <label for="setting-location" data-i18n="site_location">الموقع الجغرافي</label>
              <input class="form-control" id="setting-location" name="location" type="text" maxlength="250" required>
            </div>
            <div class="field-group">
              <label for="setting-instagram" data-i18n="site_instagram">رابط إنستغرام</label>
              <input class="form-control" id="setting-instagram" name="instagramUrl" type="url" maxlength="2048">
            </div>
            <div class="field-group">
              <label for="setting-whatsapp" data-i18n="site_whatsapp">رقم واتساب مع رمز الدولة</label>
              <input class="form-control" id="setting-whatsapp" name="whatsappNumber" type="tel" inputmode="numeric" pattern="[0-9]{8,20}" maxlength="20" required>
            </div>
          </form>
          <p class="settings-message" id="settings-message" role="status" hidden></p>
        </section>

        <section class="settings-note">
          <span class="section-icon"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
          <p data-i18n="settings_content_note">لتعديل ألوان الهوية والنصوص والخدمات والبرامج، استخدم صفحة «محتوى الصفحة»؛ تُحفظ التغييرات هناك في قاعدة البيانات نفسها.</p>
          <a class="btn add-button" href="content.php" data-i18n="content_nav">محتوى الصفحة</a>
        </section>
      </div>
    </main>
  </div>
  <div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div id="save-toast" class="toast" role="status" aria-live="polite" aria-atomic="true"><div class="toast-body"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span id="toast-message"></span></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/i18n.js"></script>
  <script src="../js/shell.js"></script>
  <script src="../js/settings.js"></script>
</body>
</html>
