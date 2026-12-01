<?php
require_once __DIR__ . '/guard.php';
$dashboardUser = require_dashboard_page();
$currentPage = 'content';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#03213D">
  <title data-i18n="content_page_title">محتوى الموقع | مدار تك</title>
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
        <div><p class="eyebrow" data-i18n="admin_area">مساحة الإدارة</p><h1 data-i18n="content_nav">محتوى الصفحة</h1></div>
        <div class="topbar-actions">
          <button type="button" class="btn btn-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
          <button type="button" class="btn btn-theme" data-theme-toggle onclick="toggleTheme()" aria-label="التبديل إلى الوضع الداكن"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
          <button type="button" class="btn save-button" id="save-button"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span data-i18n="save_changes">حفظ التغييرات</span></button>
        </div>
      </header>

      <div class="content-column">
        <section class="editor-section" id="colors" aria-labelledby="colors-title">
          <div class="section-heading"><span class="section-icon"><i class="fa-solid fa-droplet"></i></span><div><h2 id="colors-title" data-i18n="colors_title">ألوان الهوية</h2><p data-i18n="colors_desc">تحكم في الألوان الأساسية للموقع.</p></div></div>
          <div class="color-grid">
            <label class="color-field" for="color-primary"><span><strong data-i18n="primary_color">اللون الأساسي</strong><small>Primary</small></span><input type="color" id="color-primary" name="primary" value="#03213d"></label>
            <label class="color-field" for="color-accent"><span><strong data-i18n="accent_color">اللون المميز</strong><small>Accent</small></span><input type="color" id="color-accent" name="accent" value="#d5e159"></label>
            <label class="color-field" for="color-text"><span><strong data-i18n="text_color">لون النصوص</strong><small>Text</small></span><input type="color" id="color-text" name="text" value="#333333"></label>
            <label class="color-field" for="color-bg"><span><strong data-i18n="background_color">لون الخلفية</strong><small>Background</small></span><input type="color" id="color-bg" name="bg" value="#dad9d9"></label>
          </div>
        </section>

        <section class="editor-section" id="texts" aria-labelledby="texts-title">
          <div class="section-heading"><span class="section-icon"><i class="fa-solid fa-align-right"></i></span><div><h2 id="texts-title" data-i18n="texts_title">النصوص الرئيسية</h2><p data-i18n="texts_desc">حدّث العناوين والعبارات التي تظهر في الصفحة.</p></div></div>
          <div class="text-fields">
            <div class="field-group"><label for="hero-title" data-i18n="hero_title_field">عنوان الواجهة</label><input class="form-control" id="hero-title" data-content-field="heroTitle" type="text"></div>
            <div class="field-group"><label for="hero-desc" data-i18n="hero_desc_field">وصف الواجهة</label><textarea class="form-control" id="hero-desc" data-content-field="heroDesc" rows="4"></textarea></div>
            <div class="field-group"><label for="about-title" data-i18n="about_title_field">عنوان من نحن</label><input class="form-control" id="about-title" data-content-field="aboutTitle" type="text"></div>
            <div class="field-group"><label for="about-desc" data-i18n="about_desc_field">وصف من نحن</label><textarea class="form-control" id="about-desc" data-content-field="aboutDesc" rows="4"></textarea></div>
          </div>
        </section>

        <section class="editor-section" id="services" aria-labelledby="services-title">
          <div class="section-heading section-heading-actions">
            <div class="heading-copy"><span class="section-icon"><i class="fa-solid fa-layer-group"></i></span><div><h2 id="services-title" data-i18n="sidebar_services">الخدمات</h2><p data-i18n="services_panel_desc">أضف الخدمات أو عدّلها واحذف ما لم يعد متاحاً.</p></div></div>
            <button type="button" class="btn add-button" id="add-service"><i class="fa-solid fa-plus" aria-hidden="true"></i><span data-i18n="add_service">إضافة خدمة</span></button>
          </div>
          <div id="services-list" class="items-list" aria-live="polite"></div>
          <p class="empty-state" id="services-empty" data-i18n="service_empty" hidden>لا توجد خدمات بعد.</p>
        </section>

        <section class="editor-section" id="programs" aria-labelledby="programs-title">
          <div class="section-heading section-heading-actions">
            <div class="heading-copy"><span class="section-icon"><i class="fa-solid fa-graduation-cap"></i></span><div><h2 id="programs-title" data-i18n="programs_panel_title">البرامج التدريبية</h2><p data-i18n="programs_panel_desc">أدرج البرامج المتاحة للزوار.</p></div></div>
            <button type="button" class="btn add-button" id="add-program"><i class="fa-solid fa-plus" aria-hidden="true"></i><span data-i18n="add_program">إضافة برنامج</span></button>
          </div>
          <div id="programs-list" class="items-list" aria-live="polite"></div>
          <p class="empty-state" id="programs-empty" data-i18n="program_empty" hidden>لا توجد برامج بعد.</p>
        </section>
      </div>
    </main>
  </div>

  <div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div id="save-toast" class="toast" role="status" aria-live="polite" aria-atomic="true"><div class="toast-body"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span id="toast-message" data-i18n="saved_successfully">تم الحفظ بنجاح</span></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/i18n.js"></script>
  <script src="../js/dashboard.js"></script>
  <script src="../js/shell.js"></script>
</body>
</html>
