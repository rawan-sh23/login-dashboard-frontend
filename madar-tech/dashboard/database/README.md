# إعداد قاعدة بيانات مدار تك

يحتاج المشروع إلى PHP 8.1 أو أحدث، وMySQL/MariaDB، وامتداد `pdo_mysql`. لا تفتح صفحات HTML عبر `file://`؛ شغّل المشروع من خادم PHP.

## إعداد MySQL

1. شغّل MySQL من XAMPP أو ثبّت MySQL/MariaDB.
2. استورد `dashboard/database/schema.sql` باستخدام phpMyAdmin أو عميل MySQL. ينشئ الملف جداول `users` و`remember_tokens` و`site_content` (ويُبقي جدول `admin_users` القديم دون استخدام).
3. انسخ `dashboard/php/api-config.example.php` إلى `dashboard/php/api-config.local.php`، ثم عدّل اسم المستخدم وكلمة المرور لتطابق إعداد MySQL لديك. لا ترفع `api-config.local.php` إلى Git.
4. من مجلد المشروع، أنشئ حساب مدير وحساب محرر حقيقيين من الطرفية:

   ```powershell
   php dashboard\php\database-seed_users.php
   ```

   أدخل بريدًا وكلمة مرور مختلفة لكل حساب. تُخزّن كلمات المرور مجزأة. الأداة تطلب كلمة المرور عبر الطرفية المحلية؛ لا تضع كلمات المرور في الملفات أو ترسلها في المحادثة. الحد الأدنى 12 حرفًا.

   ولإنشاء مدير واحد إضافي لاحقًا استخدم `php dashboard\php\database-create_admin.php`. من صفحة `dashboard/php/users.php` يستطيع المدير إضافة الحسابات وتعديلها أو تعطيلها؛ المحرر يستطيع تعديل المحتوى وإعدادات الموقع.

5. شغّل خادم PHP المحلي من مجلد المشروع:

   ```powershell
   php -S localhost:8000 -t . dashboard\php\router.php
   ```

   افتح `http://localhost:8000/madar.html`، وصفحة الدخول على `http://localhost:8000/dashboard/authentication/login.html`. صفحة الدخول القديمة `dashboard/login.html` تحوّل تلقائيًا إلى موقعها الجديد. صفحات اللوحة تتحقق من الجلسة على الخادم قبل عرض محتواها. صفحة `dashboard/php/index.php` هي النظرة العامة، و`dashboard/php/content.php` لتحرير الألوان والنصوص والخدمات والبرامج، و`dashboard/php/settings.php` لإعدادات اسم الموقع وبيانات التواصل. تُحفظ هذه البيانات في `site_content` داخل قاعدة البيانات وتظهر على الموقع العام. خيار «تذكرني» ينشئ رمزًا عشوائيًا صالحًا 30 يومًا، ويُخزَّن تجزئه فقط في قاعدة البيانات.

تُعرض صفحات موحدة لأخطاء HTTP المستخدمة في التطبيق (400، 401، 403، 404، 405، 409، 413، 422، 500). سجّل الدخول ثم افتح `dashboard/php/error-scenarios.php` لمعاينة كل حالة وسيناريوها. روابط المعاينة لا تغيّر بيانات الموقع. في Apache/XAMPP، يربط `dashboard/.htaccess` أخطاء صفحات لوحة التحكم بصفحة `dashboard/php/error.php`.

في الاستضافة، استخدم HTTPS، وعيّن إعدادات قاعدة البيانات عبر متغيرات البيئة `MADAR_DB_HOST` و`MADAR_DB_PORT` و`MADAR_DB_NAME` و`MADAR_DB_USER` و`MADAR_DB_PASSWORD`، أو ملف الإعداد المحلي غير المتعقّب.
