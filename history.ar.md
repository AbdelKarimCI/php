# سجل المستودع

يوثق هذا الملف أبرز الالتزامات في مستودع php باللغة العربية.

## التسلسل الزمني

### 2018-09-19 | HEAD
- الرسالة: الترقية إلى Laravel 5.7 مع تفعيل التحقق من البريد الإلكتروني.
- السياق (من README): تطبيق Laravel 5.7 (الإصدار 5.7.3 مع Mix 2.1.x وAxios 0.18 وVue 2.5.17).
- النقاط الرئيسية في README:
  - تفعيل التحقق من البريد الإلكتروني (`MustVerifyEmail`) مع الروابط الموقعة (`signed`) والوسيط `verified` لحماية لوحة التحكم.
  - استخدام `fideloper/proxy` 4.x، وأوامر Composer الحديثة `@php ... --ansi`، وتحديث الحزمة الأمامية إلى Laravel Mix 2.1.x.
  - إضافة ترحيل `email_verified_at` وضبط النموذج `User` ليحول القيمة إلى نوع `datetime`.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2018-03-20 | 5.5-lts
- الرسالة: تحديث Laravel 5.5 (إصدار LTS) مع دعم PHP 7.2.
- السياق (من README): تطبيق Laravel 5.5 LTS (متوافق مع PHP >= 7.2.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` مع الاعتماد على Mix 1.x وPHP 7.2.
- النقاط الرئيسية في README:
  - استخدام موارد JSON (`JsonResource::withoutWrapping()`) للحفاظ على شكل الاستجابات التاريخي.
  - تفعيل وسيط `TrustProxies` وتحديث أولويات الوسطاء وأوامر Composer لتتوافق مع Laravel 5.5.
  - فرض منصة PHP 7.2 في `composer.json` وإزالة أوامر `artisan optimize` القديمة.
  - تحديث الوثائق الخاصة بالتثبيت والاختبارات والملاحظات.

### 2017-09-19 | 02cd66d
- الرسالة: الترقية إلى Laravel 5.5 (إصدار LTS).
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README:
  - PHP 7.1.x مع إضافة `openssl`.
  - Composer.
  - Node.js / NPM (Laravel Mix).
  - MySQL 5.6+ أو MariaDB.
  - تقسيم ملفات التوجيه (`web.php`, `api.php`, `console.php`, `channels.php`) وفق هيكل Laravel 5.4 (جلسات وCSRF وAPI عديمة الحالة وأوامر Artisan وقنوات البث).

### 2017-03-01 | 744833c
- الرسالة: الترقية إلى Laravel 5.4.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README مماثلة لما ورد في إصدار 5.4 (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2016-09-13 | 1bc043e
- الرسالة: الانتقال إلى Laravel 5.3.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README:
  - PHP 7.1.x مع إضافة `openssl`.
  - Composer.
  - Node.js / NPM (Laravel Mix).
  - MySQL 5.6+ أو MariaDB.
  - تقسيم ملفات التوجيه كما في Laravel 5.4 (جلسات، CSRF، API عديمة الحالة، أوامر Artisan، قنوات البث).

### 2016-02-15 | 1afb2d4
- الرسالة: الانتقال إلى Laravel 5.2.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README تبقى مطابقة للنسخ السابقة (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2015-09-16 | 3d5f1d1
- الرسالة: الانتقال إلى Laravel 5.1 (إصدار LTS).
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README كما في الإصدارات الأخرى (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).

### 2015-03-10 | 50a787f
- الرسالة: إطلاق نسخة Laravel 5.0 الخاصة بالفوترة.
- السياق (من README): تطبيق Laravel 5.4 (متوافق مع PHP >= 7.1.0) يعيد بناء مشروعي .NET `WebApiApp` و`WebFormsApp` باستخدام MySQL.
- النقاط الرئيسية في README هي نفسها (PHP 7.1.x، Composer، Mix، MySQL 5.6+، تقسيم ملفات التوجيه).
