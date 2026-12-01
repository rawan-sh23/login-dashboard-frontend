<?php
$currentPage = $currentPage ?? '';
$dashboardUser = $dashboardUser ?? [];
$isManager = ($dashboardUser['role'] ?? '') === 'manager';
$roleKey = $isManager ? 'role_manager' : 'role_editor';
$email = htmlspecialchars((string) ($dashboardUser['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<aside class="sidebar" aria-label="التنقل في لوحة التحكم">
  <a class="brand" href="index.php">
    <span class="brand-mark"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>
    <span><strong>مدار تك</strong><small data-i18n="brand_subtitle">إدارة المحتوى</small></span>
  </a>
  <p class="sidebar-label" data-i18n="admin_area">إدارة الموقع</p>
  <nav class="sidebar-nav">
    <a class="sidebar-link<?= $currentPage === 'overview' ? ' active' : '' ?>" href="index.php"<?= $currentPage === 'overview' ? ' aria-current="page"' : '' ?>>
      <i class="fa-solid fa-chart-pie" aria-hidden="true"></i><span data-i18n="overview_nav">نظرة عامة</span>
    </a>
    <a class="sidebar-link<?= $currentPage === 'content' ? ' active' : '' ?>" href="content.php"<?= $currentPage === 'content' ? ' aria-current="page"' : '' ?>>
      <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span data-i18n="content_nav">محتوى الصفحة</span>
    </a>
    <?php if ($isManager): ?>
      <a class="sidebar-link<?= $currentPage === 'users' ? ' active' : '' ?>" href="users.php"<?= $currentPage === 'users' ? ' aria-current="page"' : '' ?>>
        <i class="fa-solid fa-users" aria-hidden="true"></i><span data-i18n="users_nav">المستخدمون</span>
      </a>
    <?php endif; ?>
    <a class="sidebar-link<?= $currentPage === 'settings' ? ' active' : '' ?>" href="settings.php"<?= $currentPage === 'settings' ? ' aria-current="page"' : '' ?>>
      <i class="fa-solid fa-gear" aria-hidden="true"></i><span data-i18n="settings_nav">الإعدادات</span>
    </a>
  </nav>

  <div class="sidebar-account">
    <span class="account-avatar" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
    <span class="account-details">
      <strong data-i18n="<?= $roleKey ?>"><?= $isManager ? 'مدير الموقع' : 'محرر المحتوى' ?></strong>
      <small><?= $email ?></small>
    </span>
  </div>
  <div class="sidebar-footer">
    <a class="site-link" href="../../madar.html" target="_blank" rel="noopener">
      <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span data-i18n="site_view">عرض الموقع</span>
    </a>
    <button type="button" class="logout-link" id="logout-button">
      <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i><span data-i18n="logout">تسجيل خروج</span>
    </button>
  </div>
</aside>
