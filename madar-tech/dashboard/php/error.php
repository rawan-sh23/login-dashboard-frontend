<?php
declare(strict_types=1);

$errorPages = [
    400 => ['title' => 'error_400_title', 'message' => 'error_400_message', 'hint' => 'error_400_hint', 'titleText' => 'الطلب غير صالح', 'englishTitle' => 'Bad request', 'messageText' => 'تعذر فهم الطلب الذي أرسلته.', 'hintText' => 'راجع تنسيق البيانات وحاول مرة أخرى.', 'englishMessage' => 'We could not understand your request. Check its format and try again.'],
    401 => ['title' => 'error_401_title', 'message' => 'error_401_message', 'hint' => 'error_401_hint', 'titleText' => 'يلزم تسجيل الدخول', 'englishTitle' => 'Authentication required', 'messageText' => 'تحتاج إلى تسجيل الدخول للوصول إلى هذه الصفحة.', 'hintText' => 'سجّل الدخول بحسابك ثم حاول مجددًا.', 'englishMessage' => 'Sign in to access this page, then try again.'],
    403 => ['title' => 'error_403_title', 'message' => 'error_403_message', 'hint' => 'error_403_hint', 'titleText' => 'الوصول غير مسموح', 'englishTitle' => 'Access forbidden', 'messageText' => 'ليس لديك الصلاحية اللازمة لتنفيذ هذا الإجراء.', 'hintText' => 'تواصل مع مدير الموقع إذا كنت تحتاج إلى هذه الصلاحية.', 'englishMessage' => 'You do not have permission for this action. Contact the site manager if needed.'],
    404 => ['title' => 'error_404_title', 'message' => 'error_404_message', 'hint' => 'error_404_hint', 'titleText' => 'الصفحة غير موجودة', 'englishTitle' => 'Page not found', 'messageText' => 'لم نتمكن من العثور على الصفحة التي طلبتها.', 'hintText' => 'قد يكون الرابط غير صحيح أو أن الصفحة نُقلت.', 'englishMessage' => 'The page may have moved or been removed. Check the address or return to the home page.'],
    405 => ['title' => 'error_405_title', 'message' => 'error_405_message', 'hint' => 'error_405_hint', 'titleText' => 'طريقة الطلب غير مدعومة', 'englishTitle' => 'Method not allowed', 'messageText' => 'الخادم لا يقبل طريقة الطلب المستخدمة لهذه الصفحة.', 'hintText' => 'ارجع إلى الصفحة السابقة أو افتح الصفحة من جديد.', 'englishMessage' => 'This page does not accept the request method used. Go back or open it again.'],
    409 => ['title' => 'error_409_title', 'message' => 'error_409_message', 'hint' => 'error_409_hint', 'titleText' => 'تعارض في البيانات', 'englishTitle' => 'Conflict', 'messageText' => 'تعذر إكمال العملية بسبب تعارض مع بيانات موجودة.', 'hintText' => 'راجع البيانات الحالية ثم أعد المحاولة.', 'englishMessage' => 'The operation conflicts with existing data. Review the current information and retry.'],
    413 => ['title' => 'error_413_title', 'message' => 'error_413_message', 'hint' => 'error_413_hint', 'titleText' => 'حجم الطلب كبير جدًا', 'englishTitle' => 'Payload too large', 'messageText' => 'البيانات المرسلة تتجاوز الحجم المسموح به.', 'hintText' => 'قلّل حجم البيانات ثم أرسلها مرة أخرى.', 'englishMessage' => 'The submitted data is too large. Reduce its size and submit again.'],
    422 => ['title' => 'error_422_title', 'message' => 'error_422_message', 'hint' => 'error_422_hint', 'titleText' => 'تعذر التحقق من البيانات', 'englishTitle' => 'Unprocessable request', 'messageText' => 'الطلب مفهوم، لكن بعض البيانات غير صالحة.', 'hintText' => 'تحقق من الحقول المطلوبة وصيغها.', 'englishMessage' => 'Some submitted data is invalid. Check the required fields and their formats.'],
    500 => ['title' => 'error_500_title', 'message' => 'error_500_message', 'hint' => 'error_500_hint', 'titleText' => 'حدث خطأ في الخادم', 'englishTitle' => 'Server error', 'messageText' => 'واجه الخادم مشكلة أثناء معالجة طلبك.', 'hintText' => 'حاول مرة أخرى لاحقًا. لم نعرض تفاصيل تقنية حفاظًا على أمان الموقع.', 'englishMessage' => 'The server encountered a problem. Try again later; technical details are hidden for your security.'],
];

$requestedStatus = filter_var($_GET['status'] ?? null, FILTER_VALIDATE_INT);
$statusCode = is_int($requestedStatus) && isset($errorPages[$requestedStatus]) ? $requestedStatus : 404;
$error = $errorPages[$statusCode];
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$projectRoot = realpath(dirname(__DIR__, 2));
$appBasePath = '/';
if (
    $documentRoot !== false
    && $projectRoot !== false
    && str_starts_with(strtolower($projectRoot), strtolower($documentRoot . DIRECTORY_SEPARATOR))
) {
    $relativeRoot = substr($projectRoot, strlen($documentRoot));
    $relativeRoot = trim(str_replace(DIRECTORY_SEPARATOR, '/', $relativeRoot), '/');
    $appBasePath = $relativeRoot === '' ? '/' : '/' . $relativeRoot . '/';
}
$homeUrl = $appBasePath . 'madar.html';
$dashboardUrl = $appBasePath . 'dashboard/php/index.php';
http_response_code($statusCode);
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#03213D">
  <title><?= $statusCode ?> | مدار تك</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= htmlspecialchars($appBasePath . 'assets/css/error.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
  <main class="error-page">
    <section class="error-card" aria-labelledby="error-title">
      <a class="error-brand" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>"><span class="error-brand-mark"><i class="fa-solid fa-compass" aria-hidden="true"></i></span><strong>مدار تك</strong></a>
      <p class="error-code" dir="ltr"><span><?= $statusCode ?></span></p>
      <h1 id="error-title" data-i18n="<?= htmlspecialchars($error['title'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($error['titleText'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="error-subtitle" dir="ltr"><?= $statusCode ?> · <?= htmlspecialchars($error['englishTitle'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="error-message" data-i18n="<?= htmlspecialchars($error['message'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($error['messageText'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="error-hint" data-i18n="<?= htmlspecialchars($error['hint'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($error['hintText'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="error-english" lang="en" dir="ltr"><?= htmlspecialchars($error['englishMessage'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="error-actions">
        <a class="error-primary" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>" data-i18n="error_home">الصفحة الرئيسية</a>
        <a class="error-secondary" href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>" data-i18n="error_dashboard">لوحة التحكم</a>
      </div>
    </section>
    <footer class="error-footer">
      <button type="button" class="error-language" data-language-toggle onclick="setLanguage(getCurrentLang() === 'ar' ? 'en' : 'ar')" aria-label="التبديل إلى اللغة الإنجليزية">EN</button>
    </footer>
  </main>
  <script src="<?= htmlspecialchars($appBasePath . 'assets/js/i18n.js', ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
