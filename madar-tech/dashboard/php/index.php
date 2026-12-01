<?php
require_once __DIR__ . '/guard.php';
$dashboardUser = require_dashboard_page();
$currentPage = 'overview';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#03213D">
  <title data-i18n="overview_title">نظرة عامة | مدار تك</title>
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
        <div>
          <p class="eyebrow" data-i18n="admin_area">مساحة الإدارة</p>
          <h1 data-i18n="overview_title">نظرة عامة</h1>
          <p class="overview-welcome">
            <span data-i18n="overview_welcome">مرحبًا بك في لوحة التحكم،</span>
            <strong><?= htmlspecialchars((string) $dashboardUser['email'], ENT_QUOTES, 'UTF-8') ?></strong>
          </p>
        </div>
        <div class="topbar-actions">
          <button type="button" class="btn btn-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
          <button type="button" class="btn btn-theme" data-theme-toggle onclick="toggleTheme()" aria-label="التبديل إلى الوضع الداكن"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
        </div>
      </header>

      <div class="content-column">
        <section class="overview-intro">
          <div>
            <h2 data-i18n="overview_subtitle">ملخص حالة الموقع ومحتواه</h2>
            <p data-i18n="overview_description">تابع المحتوى المحفوظ وانتقل مباشرة إلى أدوات الإدارة.</p>
          </div>
          <span class="storage-badge" id="storage-status" role="status">
            <i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i>
            <span data-i18n="checking_database">جارٍ الاتصال بقاعدة البيانات</span>
          </span>
        </section>

        <p class="overview-error" id="overview-error" role="alert" hidden></p>

        <section class="overview-stats" aria-label="إحصاءات الموقع">
          <article class="stat-card">
            <span class="stat-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
            <p data-i18n="services_count">الخدمات</p>
            <strong id="services-count">—</strong>
          </article>
          <article class="stat-card">
            <span class="stat-icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
            <p data-i18n="programs_count">البرامج التدريبية</p>
            <strong id="programs-count">—</strong>
          </article>
          <article class="stat-card">
            <span class="stat-icon"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></span>
            <p data-i18n="editable_texts">النصوص الرئيسية</p>
            <strong>4</strong>
          </article>
          <article class="stat-card">
            <span class="stat-icon"><i class="fa-solid fa-palette" aria-hidden="true"></i></span>
            <p data-i18n="saved_colors">ألوان الهوية</p>
            <strong>4</strong>
          </article>
        </section>

        <section class="overview-panels">
          <article class="overview-panel">
            <div class="section-heading">
              <span class="section-icon"><i class="fa-solid fa-database" aria-hidden="true"></i></span>
              <div><h2 data-i18n="content_status">حالة المحتوى</h2><p data-i18n="content_status_desc">حالة البيانات التي تظهر على الموقع.</p></div>
            </div>
            <div class="status-row">
              <span data-i18n="database_connection">اتصال قاعدة البيانات</span>
              <strong id="database-connection" data-i18n="checking_database">جارٍ التحقق</strong>
            </div>
            <div class="status-row">
              <span data-i18n="last_saved">آخر حفظ</span>
              <strong id="last-saved" data-i18n="loading_data">جارٍ التحميل</strong>
            </div>
            <div class="status-row">
              <span data-i18n="published_content">محتوى الموقع</span>
              <strong id="published-content" data-i18n="loading_data">جارٍ التحميل</strong>
            </div>
          </article>
          <article class="overview-panel quick-actions">
            <div class="section-heading">
              <span class="section-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
              <div><h2 data-i18n="quick_access">وصول سريع</h2><p data-i18n="quick_access_desc">انتقل إلى أهم صفحات إدارة الموقع.</p></div>
            </div>
            <a class="quick-action" href="content.php">
              <span><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span data-i18n="edit_content">تحرير محتوى الصفحة</span></span>
              <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>
            <a class="quick-action" href="settings.php">
              <span><i class="fa-solid fa-gear" aria-hidden="true"></i><span data-i18n="settings_nav">إعدادات الموقع</span></span>
              <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>
            <a class="quick-action" href="error-scenarios.php">
              <span><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i><span data-i18n="error_scenarios_title">سيناريوهات الأخطاء</span></span>
              <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>
          </article>
        </section>
      </div>
    </main>
  </div>
  <script src="../../assets/js/i18n.js"></script>
  <script src="../js/shell.js"></script>
  <script src="../js/overview.js"></script>
</body>
</html>
