# سجل المستودع

يوثق هذا الملف أبرز الالتزامات في مستودع php باللغة العربية.

## التسلسل الزمني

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
  - تفعيل التحقق من البريد الإلكتروني (MustVerifyEmail) مع الروابط الموقعة (signed) والوسيط erified.
  - استخدام ideloper/proxy 4.x، وأوامر Composer الحديثة @php ... --ansi، وتحديث الحزمة الأمامية إلى Mix 2.1.x.
  - إضافة ترحيل mail_verified_at وضبط النموذج User ليحوّل القيمة إلى نوع datetime.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2018-03-20 | 5.5-lts
- الرسالة: تحديث Laravel 5.5 (إصدار LTS) مع دعم PHP 7.2.
- السياق (من README): تطبيق Laravel 5.5 LTS (متوافق مع PHP >= 7.2.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp مع الاعتماد على Mix 1.x وPHP 7.2.
- أبرز النقاط من README:
  - استخدام موارد JSON (JsonResource::withoutWrapping()) للحفاظ على شكل الاستجابات التاريخي.
  - تفعيل وسيط TrustProxies وتحديث أولويات الوسطاء وأوامر Composer لتتوافق مع Laravel 5.5.
  - فرض منصة PHP 7.2 في composer.json وإزالة أوامر rtisan optimize.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2017-09-19 | 02cd66d
- الرسالة: الترقية إلى Laravel 5.5 (إصدار LTS).
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET WebApiApp وWebFormsApp باستخدام MySQL.
- أبرز النقاط من README:
  - PHP 7.1.x مع إضافة openssl.
  - Composer.
  - Node.js / NPM (Laravel Mix).
  - MySQL 5.6+ أو MariaDB.
  - تقسيم ملفات التوجيه (web.php, pi.php, console.php, channels.php) وفق هيكل Laravel 5.4.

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
