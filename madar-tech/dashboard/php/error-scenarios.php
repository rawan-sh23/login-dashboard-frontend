<?php
require_once __DIR__ . '/guard.php';
$dashboardUser = require_dashboard_page();
$currentPage = '';
$scenarios = [
    400 => ['title' => 'error_400_title', 'scenario' => 'scenario_400'],
    401 => ['title' => 'error_401_title', 'scenario' => 'scenario_401'],
    403 => ['title' => 'error_403_title', 'scenario' => 'scenario_403'],
    404 => ['title' => 'error_404_title', 'scenario' => 'scenario_404'],
    405 => ['title' => 'error_405_title', 'scenario' => 'scenario_405'],
    409 => ['title' => 'error_409_title', 'scenario' => 'scenario_409'],
    413 => ['title' => 'error_413_title', 'scenario' => 'scenario_413'],
    422 => ['title' => 'error_422_title', 'scenario' => 'scenario_422'],
    500 => ['title' => 'error_500_title', 'scenario' => 'scenario_500'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#03213D">
  <title data-i18n="error_scenarios_title">سيناريوهات الأخطاء | مدار تك</title>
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
        <div><p class="eyebrow" data-i18n="admin_area">مساحة الإدارة</p><h1 data-i18n="error_scenarios_title">سيناريوهات الأخطاء</h1></div>
        <div class="topbar-actions">
          <button type="button" class="btn btn-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
          <button type="button" class="btn btn-theme" data-theme-toggle onclick="toggleTheme()" aria-label="التبديل إلى الوضع الداكن"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
        </div>
      </header>
      <div class="content-column">
        <p class="scenario-intro" data-i18n="error_scenarios_description">اختر أي حالة لفتح صفحة الخطأ المقابلة ومعاينة الرسالة والإجراء المقترح. هذه روابط معاينة ولا تغيّر بيانات الموقع.</p>
        <section class="error-scenario-grid" aria-label="سيناريوهات الأخطاء">
          <?php foreach ($scenarios as $status => $scenario): ?>
            <article class="error-scenario-card">
              <span class="scenario-code"><?= $status ?></span>
              <h2 data-i18n="<?= htmlspecialchars($scenario['title'], ENT_QUOTES, 'UTF-8') ?>"></h2>
              <p data-i18n="<?= htmlspecialchars($scenario['scenario'], ENT_QUOTES, 'UTF-8') ?>"></p>
              <a class="btn add-button" href="error.php?status=<?= $status ?>&amp;demo=1" target="_blank" rel="noopener">
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span data-i18n="view_error_scenario">معاينة النتيجة</span>
              </a>
            </article>
          <?php endforeach; ?>
        </section>
      </div>
    </main>
  </div>
  <script src="../../assets/js/i18n.js"></script>
  <script src="../js/shell.js"></script>
</body>
</html>
