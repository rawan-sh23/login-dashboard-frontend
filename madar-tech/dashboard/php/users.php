<?php
require_once __DIR__ . '/guard.php';
$dashboardUser = require_dashboard_page(true);
$currentPage = 'users';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#03213D">
  <title data-i18n="users_title">إدارة المستخدمين | مدار تك</title>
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
        <div><p class="eyebrow" data-i18n="admin_area">مساحة الإدارة</p><h1 data-i18n="users_title">إدارة المستخدمين</h1></div>
        <div class="topbar-actions">
          <button type="button" class="btn btn-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
          <button type="button" class="btn btn-theme" data-theme-toggle onclick="toggleTheme()" aria-label="التبديل إلى الوضع الداكن"><i class="fa-solid fa-moon"></i></button>
        </div>
      </header>

      <div class="content-column">
        <section class="editor-section" aria-labelledby="users-heading">
          <div class="section-heading">
            <span class="section-icon"><i class="fa-solid fa-users"></i></span>
            <div><h2 id="users-heading" data-i18n="users_title">إدارة المستخدمين</h2><p data-i18n="users_description">إضافة حسابات المدير والمحرر وتحديثها.</p></div>
          </div>

          <form id="user-create-form" class="user-form-grid" autocomplete="off">
            <div class="field-group">
              <label for="new-user-email" data-i18n="email">البريد الإلكتروني</label>
              <input class="form-control" id="new-user-email" name="email" type="email" autocomplete="off" required>
            </div>
            <div class="field-group">
              <label for="new-user-password" data-i18n="new_password">كلمة مرور جديدة (12 حرفًا على الأقل)</label>
              <input class="form-control" id="new-user-password" name="password" type="password" minlength="12" autocomplete="new-password" required>
            </div>
            <div class="field-group">
              <label for="new-user-role" data-i18n="user_role">الدور</label>
              <select class="form-select" id="new-user-role" name="role" required>
                <option value="manager" data-i18n="role_manager">مدير الموقع</option>
                <option value="editor" data-i18n="role_editor">محرر المحتوى</option>
              </select>
            </div>
            <div class="field-group">
              <label for="new-user-status" data-i18n="user_status">الحالة</label>
              <select class="form-select" id="new-user-status" name="status" required>
                <option value="active" data-i18n="status_active">نشط</option>
                <option value="inactive" data-i18n="status_inactive">غير نشط</option>
              </select>
            </div>
            <button type="submit" class="btn add-button"><i class="fa-solid fa-user-plus" aria-hidden="true"></i><span data-i18n="add_user">إضافة مستخدم</span></button>
          </form>

          <p id="users-error" class="users-message" role="alert" hidden></p>
          <div class="user-table-wrap">
            <table class="user-table">
              <thead>
                <tr>
                  <th scope="col" data-i18n="email">البريد الإلكتروني</th>
                  <th scope="col" data-i18n="password">كلمة المرور</th>
                  <th scope="col" data-i18n="user_role">الدور</th>
                  <th scope="col" data-i18n="user_status">الحالة</th>
                  <th scope="col" data-i18n="created_at">تاريخ الإنشاء</th>
                  <th scope="col" data-i18n="actions">الإجراءات</th>
                </tr>
              </thead>
              <tbody id="users-table-body"></tbody>
            </table>
          </div>
          <p id="users-empty" class="empty-state" data-i18n="users_empty" hidden>لا توجد حسابات بعد.</p>
        </section>
      </div>
    </main>
  </div>

  <div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div id="save-toast" class="toast" role="status" aria-live="polite" aria-atomic="true"><div class="toast-body"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span id="toast-message"></span></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/i18n.js"></script>
  <script src="../js/users.js"></script>
  <script src="../js/shell.js"></script>
</body>
</html>
