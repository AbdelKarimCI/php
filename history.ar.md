# سجل المستودع

يوثق هذا الملف أبرز الالتزامات في مستودع php باللغة العربية.

## التسلسل الزمني

### 2025-02-12 | 11.2
- الرسالة: اعتماد PHP 8.4، دمج Sanctum، خدمة تقارير موحدة، وأدوات تحليلات عبر CLI
- السياق (من README): جناح الفوترة Laravel 11 على PHP 8.4 مع API محمية بـ Sanctum، تبويب تقارير في تطبيق سطح المكتب Vue، لوحة معلومات Blade، وأمر billing:report بالإضافة إلى كائن قيمة Money يستخدم خاصية property hooks في PHP 8.4.
- أبرز النقاط:
  - تحديث Composer إلى php ^8.4، تهيئة Sanctum (ملف config/sanctum.php، حارس auth:sanctum، هجرة personal_access_tokens، إضافة HasApiTokens للموديل User، وتفعيل middleware stateful).
  - خدمة جديدة App\\Services\\Billing\\BillingReportService تغذي /api/reports/summary وتبويب التقارير في سطح المكتب ولوحة /home وأمر CLI.
  - تطبيق سطح المكتب Vue حصل على تبويب **التقارير** مع مرشحات فترة وبطاقات KPI وجداول لأفضل العملاء/المنتجات وقائمة بالفواتير الأحدث.
  - أمر Artisan php artisan billing:report يستفيد من Laravel Prompts ويدعم الخيارات --from و--to و--json لإخراج التحليلات في الطرفية.
  - إظهار ميزات PHP 8.4 عبر كائن القيمة App\\ValueObjects\\Money لضمان دقة الأرقام داخل FactureService ونموذج Facture.
  - تحديثات اختبارية (BillingApiTest لرموز Sanctum) واختبارات جديدة (BillingReportTest, BillingReportCommandTest) مع تحديث README والسجلات.

### 2024-04-24 | 11.0
- الرسالة: الترقية إلى Laravel 11 وPHP 8.3 (خدمة نطاق، أمر CRUD، صحة، اختبارات إضافية)
- السياق (من README): حزمة فوترينغ Laravel 11 (PHP 8.3، خدمة FactureService موحدة، Vite 5، وحدة تحكم تفاعلية وقابلة للبرمجة) تغطي الويب وواجهة API وتطبيق المكتب والكونسول.
- أبرز النقاط:
  - تحديث النواة إلى PHP ^8.3 و`laravel/framework ^11.0`، اعتماد bootstrap `Application::configure`، ملفات `public/index.php` و`artisan` الجديدة، مسار `/health` وملف `.env.example` المحسّن (اللغة، المنطقة الزمنية، Vite، إعدادات الجلسة/السجلات).
  - تحديث تبعيات Composer/NPM (Vite 5، `laravel-vite-plugin ^1.0`، Bootstrap 5.3، Sass 1.71، Guzzle 7.9، Collision 8، Ignition 3، PHPUnit 10.5) مع تفعيل `LOG_STACK` و`SESSION_ENCRYPT`.
  - خدمة `App\Services\Billing\FactureService` توحّد إنشاء وتحديث الفواتير (معاملات، تسوية الأسطر، إعادة احتساب الإجمالي) للاستخدام عبر الويب وواجهة API وتطبيق المكتب والكونسول.
  - أمر جديد `php artisan billing:crud` يغطي كامل CRUD (العملاء، المنتجات، الفواتير، تفاصيل الفاتورة) عبر حمولات JSON، مع استمرار الأمر التفاعلي `billing:interactive`.
  - تعزيز حزمة الاختبارات (`tests/Unit/FactureServiceTest`, `tests/Feature/BillingCrudCommandTest`)، تحديث وثائق README/portfolio باللغات FR/EN/AR، وإتاحة نقطة صحة JSON.

### 2023-04-18 | 10.0
- الرسالة: ترقية إلى Laravel 10 وPHP 8.2 (Vite، Bootstrap 5، أوامر طرفية أغنى، مجموعة اختبارات API).
- السياق (من README): حزمة فوترة Laravel 10 (Vite + Bootstrap 5، تعداد PHP 8.2، تطبيق سطح مكتب مبني بـ Vue، أمر artisan موسّع) تغطي الويب وواجهة API وسطح المكتب والطرفية.
- أبرز النقاط:
  - الترقية إلى PHP ^8.2 وإطار `laravel/framework ^10.0` مع تحديث التبعيات (`laravel/ui ^4.2`، `guzzlehttp/guzzle ^7.7`، `spatie/laravel-ignition ^2.0`، PHPUnit 10).
  - الانتقال من Laravel Mix إلى Vite (`laravel-vite-plugin`) مع أصول ESM (`resources/js/app.js`، `resources/js/desktop.js`) وتوجيهات `@vite` وواجهة Bootstrap 5 محدّثة.
  - إعادة كتابة أمر الطرفية `billing:interactive` باستخدام `#[AsCommand]` مع دعم تعديل/حذف أسطر الفواتير وتحديث العملاء والمنتجات.
  - سيناريو API متكامل جديد `tests/Feature/BillingApiTest` يغطي دورة CRUD كاملة (عميل → منتج → فاتورة → تفصيل) بمصادقة HTTP Basic.
  - تحديث بيانات التهيئة (Seeders) للعملاء والمنتجات بمعرّفات 2023 ومزامنة التوثيق (README باللغات FR/EN/AR مع ملاحظات portfolio).
### 2022-03-14 | 9.0
- الرسالة: الترقية إلى Laravel 9.0 + PHP 8.1
- السياق (من README): جناح فوترة Laravel 9 (حالات مبنية على تعدادات PHP 8.1، تطبيق سطح مكتب Vue أحادي الصفحة، أمر Artisan تفاعلي) يغطي المكتب الخلفي على الويب، واجهة REST البرمجية، وتطبيقات سطح المكتب والكونسول.
- أبرز النقاط:
  - ترقية النواة إلى `laravel/framework ^9.0`، و`laravel/ui ^4.0`، و`guzzlehttp/guzzle ^7.4`، و`spatie/laravel-ignition` مع دعم PHP 8.1.
  - إعادة كتابة الـ API باستخدام `Route::apiResource`، وFormRequests، وJsonResources، وscoped bindings، مع دعم متزامن لحمولات snake_case وPascalCase.
  - تعريف `App\Enums\FactureStatus` جديد، وترحيلات حديثة (`foreignId`، أعمدة الحالة/الدفع)، ومصانع محدثة لكل تجميعة.
  - تحديث المكتب الخلفي (نموذج فاتورة مدفوع بـ Vue)، وتطبيق `/desktop` أحادي الصفحة (Vue 2 + Axios) يستخدم `desktop/api/*`، وأمر كونسول تفاعلي `billing:interactive`.
  - تحديث README وسجل الإصدارات (بالفرنسية/الإنجليزية/العربية) لتوثيق أنواع التطبيقات الأربعة وسير العمل الجديدة.

### 2020-09-15 | 8.0
- الرسالة: الترقية إلى Laravel 8.0 مع دعم PHP >= 7.3
- السياق (من README): تطبيق Laravel 8.0 (عميل HTTP مرن، تحديد حصص ديناميكي، سر لوضع الصيانة، دفعات وظائف، Mix 5) يعيد بناء WebApiApp وWebFormsApp.
- أبرز النقاط:
  - تعريفات المسارات تعتمد الصيغة `[Controller::class, 'method']` مع `RateLimiter::for('api', ...)` وتفعيل Bootstrap للترقيم.
  - إضافة الوسطاء `TrustHosts` و`PreventRequestsDuringMaintenance`، دعم أمر `php artisan down --secret`، ودفعات الطوابير عبر `Bus::batch()`.
  - تكوين بريد بفشل تتابعي (SMTP ثم log)، عميل HTTP Guzzle 7، حزمة `laravel/ui ^3.0`، ونقل نموذج المستخدم إلى `App\Models\User` مع factories.
  - تحديث الواجهة الأمامية (Bootstrap 4.5.2، Mix 5، Vue 2.6.12، Axios 0.21) وتزامن وثائق الملف التعريفي.

### 2020-03-17 | 7.0
- الرسالة: الترقية إلى Laravel 7.0 مع دعم PHP >= 7.2.5
- السياق (من README): تطبيق Laravel 7.0 (Mix 5، Axios 0.19، Vue 2.6.11، عميل HTTP مرن) يعيد بناء WebApiApp و WebFormsApp.
- أبرز النقاط:
  - تحديث الحزم (laravel/framework ^7.0, fruitcake/laravel-cors, guzzlehttp/guzzle, facade/ignition, PHPUnit 8.5) وتفعيل واجهة Http الجديدة.
  - تكوين بريد متعدد النقل، ملف config/cors.php، ضبط same_site للجلسات على lax، وإضافة middleware password.confirm.
  - واجهة أمامية محدثة (Bootstrap 4.4، Laravel Mix 5، هيكلة 
esources/js و 
esources/sass) ونماذج مصادقة معاد تصميمها.
  - توثيق ومحفظة محدَّثان مع تنظيف إعدادات الاختبارات (الاعتماد على bootstrap القياسي وSQLite داخل الذاكرة).

### 2019-09-13 | 6.0-lts
- الرسالة: الترقية إلى Laravel 6.0 LTS مع دعم PHP >= 7.2.
- السياق (من README): تطبيق Laravel 6.0 (إصدار LTS، Mix 4.0، Axios 0.19، Vue 2.6.10) يعيد بناء WebApiApp و WebFormsApp على MySQL.
- أبرز النقاط من README:
  - تحديث الحزم الأساسية (`laravel/framework ^6.0`، `nunomaduro/collision ^3.0`، `phpunit/phpunit ^8.0`)، إزالة `beyondcode/laravel-dump-server` وإضافة بيانات Composer الجديدة.
  - تحديث ملفات الإعداد (`asset_url`، تخزين DynamoDB، خيار same_site، قناة سجل البريد `MAIL_LOG_CHANNEL`، تعديل `.env.example`، حذف `config/compile.php`).
  - تحسينات طبقة HTTP: وسيط `CheckForMaintenanceMode` الجديد، ترتيب `Kernel` (القيود `cache.headers` وأولوية `AuthenticateSession`)، تحديث `.htaccess`، وضبط `VerifyCsrfToken` لملف XSRF.
  - تحسينات الاختبارات والبيانات: bootstrap خاص بـ PHPUnit (`tests/bootstrap.php`)، استرجاع `database/factories/UserFactory.php`، واستخدام مهيئات تعتمد على الفئات وتوقف القيود مؤقتاً أثناء التمهيد.

### 2019-03-07 | HEAD
- الرسالة: الترقية إلى Laravel 5.8 مع دعم PHP 7.3.
- السياق (من README): تطبيق Laravel 5.8 (إصدار 5.8.*, Mix 4، Axios 0.18.1، Vue 2.6.10).
- أبرز النقاط من README:
  - ملف config/logging.php الجديد مع قنوات stack، تكامل Slack/Papertrail، ومتغيرات LOG_CHANNEL وLOG_LEVEL (وحدة الاختبارات تستخدم القناة stack).
  - تحديث إعدادات البنية (cache/session، database، filesystems، queue) مع بادئة Redis باستخدام Str، ودعم same_site، وروابط storage:link.
  - تدفق تأكيد كلمة المرور (password.confirm) مع الواجهة الجديدة ومتطلبات طول 8 أحرف، مع الحفاظ على التحقق من البريد الإلكتروني.
  - تحديث الحزم (منصة PHP 7.3، Mix 4 مع sass، حزمة beyondcode dump-server، متغيرات .env الجديدة مثل AWS_ACCESS_KEY_ID وPUSHER_APP_*).

### 2018-09-19 | 5.7
- الرسالة: الترقية إلى Laravel 5.7 مع تفعيل التحقق من البريد الإلكتروني.
- السياق (من README): تطبيق Laravel 5.7 (الإصدار 5.7.3، Mix 2.1.x، Axios 0.18، Vue 2.5.17).
- أبرز النقاط من README:
  - تفعيل التحقق من البريد الإلكتروني (MustVerifyEmail) مع الروابط الموقعة (signed) والوسيط verified.
  - استخدام fideloper/proxy 4.x، وأوامر Composer الحديثة @php ... --ansi، وتحديث الحزمة الأمامية إلى Mix 2.1.x.
  - إضافة ترحيل email_verified_at وضبط النموذج User ليحوّل القيمة إلى نوع datetime.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2018-03-20 | 5.5-lts
- الرسالة: تحديث Laravel 5.5 (إصدار LTS) مع دعم PHP 7.2.
- السياق (من README): تطبيق Laravel 5.5 LTS (متوافق مع PHP >= 7.2.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp مع الاعتماد على Mix 1.x وPHP 7.2.
- أبرز النقاط من README:
  - استخدام موارد JSON (JsonResource::withoutWrapping()) للحفاظ على شكل الاستجابات التاريخي.
  - تفعيل وسيط TrustProxies وتحديث أولويات الوسطاء وأوامر Composer لتتوافق مع Laravel 5.5.
  - فرض منصة PHP 7.2 في composer.json وإزالة أوامر artisan optimize.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2017-09-19 | 02cd66d
- الرسالة: الترقية إلى Laravel 5.5 (إصدار LTS).
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README:
  - PHP 7.1.x مع إضافة openssl.
  - Composer.
  - Node.js / NPM (Laravel Mix).
  - MySQL 5.6+ أو MariaDB.
  - تقسيم ملفات التوجيه (web.php, api.php, console.php, channels.php) وفق هيكل Laravel 5.4.

### 2017-03-01 | 744833c
- الرسالة: الترقية إلى Laravel 5.4.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README مماثلة لما سبق (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2016-09-13 | 1bc043e
- الرسالة: الانتقال إلى Laravel 5.3.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README:
  - PHP 7.1.x مع إضافة openssl.
  - Composer.
  - Node.js / NPM (Laravel Mix).
  - MySQL 5.6+ أو MariaDB.
  - تقسيم ملفات التوجيه كما في Laravel 5.4.

### 2016-02-15 | 1afb2d4
- الرسالة: الانتقال إلى Laravel 5.2.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README تبقى متطابقة (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2015-09-16 | 3d5f1d1
- الرسالة: الانتقال إلى Laravel 5.1 (إصدار LTS).
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README مشابهة لما سبق (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2015-03-10 | 50a787f
- الرسالة: إطلاق نسخة Laravel 5.0 للفوترة.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).





