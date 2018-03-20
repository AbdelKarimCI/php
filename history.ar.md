# سجل المستودع

يوثق هذا المستند ترجمة عربية لمحتوى README في كل التزام من مستودع `php`.

## 2018-03-20 | HEAD

### ترقية Laravel 5.5 مع PHP 7.2
تحديث LTS (Laravel 5.5.39، PHP ‎7.2.x‎، Laravel Mix ‎1.x‎، Composer ‎1.x‎).

#### أبرز النقاط
- موارد JSON (`App\Http\Resources`) تستبدل توليد DTO للردود مع الحفاظ على المفاتيح التاريخية بفضل ‎`JsonResource::withoutWrapping()`‎.
- إضافة وسيط `TrustProxies` وترتيب أولوية الوسطاء وفق القالب الرسمي للنسخة ‎5.5‎.
- ملف ‎`composer.json`‎ يفرض PHP ‎7.2‎ (`config.platform.php = 7.2.0`) ويحذف الأوامر المتقادمة ‎`artisan optimize`‎.
- تحديث التعليمات (التثبيت، الاختبارات، curl).

## 2017-09-19 | 02cd66d

### نظام الفوترة Laravel 5.4
تطبيق Laravel 5.4 (يتطلب PHP >= 7.1.0) يحاكي مشروعي .NET `WebApiApp` (واجهة REST مؤمنة) و`WebFormsApp` (استعراض الفواتير) بالاعتماد على MySQL.

#### المتطلبات
- PHP 7.1.x مع إضافة `openssl`
- Composer
- Node.js / NPM (Laravel Mix)
- MySQL 5.6+ أو MariaDB متوافقة

#### خطوات التثبيت
1. تثبيت الاعتمادات:
   ```bash
   composer install
   ```
2. نسخ ملف البيئة وضبط القيم:
   ```bash
   cp .env.example .env
   ```
   قم بتحديث `APP_KEY` (`php artisan key:generate`) و`APP_URL` ومعلمات MySQL (`DB_*`) وأي إعدادات خاصة (cache، queue، broadcast...).
3. *(اختياري)* تثبيت الاعتمادات الأمامية وتجميع الأصول:
   ```bash
   npm install
   npm run dev
   ```
4. إنشاء قاعدة البيانات ثم تشغيل الهجرات وملفات seed:
   ```bash
   php artisan migrate --seed
   ```
5. إنشاء مستخدم واحد على الأقل (جدول `users`) للمصادقة HTTP Basic على مسارات `api/*`:
   ```bash
   php artisan tinker
   >>> App\User::create(['name' => 'admin', 'email' => 'admin@example.test', 'password' => Hash::make('motdepasse')]);
   ```

#### التشغيل
```bash
php artisan serve
```
واجهة الويب متاحة عبر `http://localhost:8000` مع لوحة فواتير وزر تحديث (مكافئ WebFormsApp).

#### واجهة REST (مكافئ WebApiApp)
جميع المسارات محمية بـ HTTP Basic. يستقبل JSON خصائص PascalCase مثل `Numero` و`DateEmission` كما في واجهة .NET.

| الطريقة والمسار | الوصف |
| ---------------- | ------ |
| `GET /api/clients` | قائمة العملاء |
| `GET /api/clients/{identifiant}` | تفاصيل عميل |
| `POST /api/clients` | إنشاء عميل |
| `PUT /api/clients/{identifiant}` | تحديث عميل |
| `DELETE /api/clients/{identifiant}` | حذف عميل |
| `GET /api/produits` | قائمة المنتجات |
| `GET /api/produits/{reference}` | تفاصيل منتج |
| `POST /api/produits` | إنشاء منتج |
| `PUT /api/produits/{reference}` | تحديث منتج |
| `DELETE /api/produits/{reference}` | حذف منتج |
| `GET /api/factures` | قائمة الفواتير (عميل + تفاصيل) |
| `GET /api/factures/{numero}` | تفاصيل فاتورة |
| `POST /api/factures` | إنشاء فاتورة وخطوطها |
| `PUT /api/factures/{numero}` | استبدال فاتورة |
| `DELETE /api/factures/{numero}` | حذف فاتورة |
| `GET /api/factures/{numero}/details` | خطوط الفاتورة |
| `GET /api/factures/{numero}/details/{reference}` | خط محدد |
| `POST /api/factures/{numero}/details` | إضافة خط |
| `PUT /api/factures/{numero}/details/{reference}` | تحديث خط |
| `DELETE /api/factures/{numero}/details/{reference}` | حذف خط |

#### البنية الوظيفية
- ملفات المسارات (`web`, `api`, `console`, `channels`) تفصل بين الويب (جلسات/CSRF) وAPI خالٍ من الحالة مع خنق 60 طلب/دقيقة، وتعريف أوامر Artisan وقنوات البث.
- المزودان `RouteServiceProvider` و`BroadcastServiceProvider` يقومان بتحميل ملفات المسارات الإضافية وتسجيل القنوات اللحظية.
- `app/Http/Kernel.php` يعرّف مجموعتي `web` و`api` مع middleware مثل `ValidatePostSize`, `TrimStrings`, `ConvertEmptyStringsToNull`, `SubstituteBindings`.
- وحدات التحكم في `app/Http/Controllers/Auth` تستخدم Traits Laravel 5.4 لتسجيل الدخول والتسجيل واستعادة كلمة المرور.
- المجلد `app/Models` يحتوي الكيانات (`Client`, `Produit`, `Facture`, `DetailFacture`) بالإضافة إلى `App\User` مع Trait `Notifiable`.
- `resources/views` تتضمن نماذج مصادقة محدثة، و`resources/assets` مع `webpack.mix.js` تضبط Laravel Mix.
- الهجرات والـ seeds توفر المخطط والبيانات التجريبية.

#### الاختبارات والأدوات
- التحقق السريع من الشيفرة:
  ```bash
  php -l app/Models/Client.php
  ```
- اختبار واجهة:
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```

#### ملاحظات
- يتم إعادة حساب إجمالي الفاتورة بعد كل تعديل.
- وحدات التحكم تقبل بيانات PascalCase أو snake_case.
- Middleware `api` يطبق خنق 60 طلب/دقيقة.
- الهجرات تعتمد InnoDB مع مفاتيح أجنبية (حذف متسلسل للخطوط).
- بنية الإشعارات والبث (Pusher، Redis...) جاهزة عبر `Notification` و`routes/channels.php`.

## 2017-03-01 | 744833c

### نظام الفوترة Laravel 5.4
نفس كود Laravel 5.4؛ المتطلبات وخطوات التثبيت وواجهات REST والبنية والأدوات والملاحظات مطابقة لإصدار 2017-09-19.

## 2016-09-13 | 1bc043e

### نظام الفوترة Laravel 5.3
تطبيق Laravel 5.3 (PHP >= 7.0.0) يوفر الوظائف نفسها مع MySQL.

#### المتطلبات
- PHP 7.0.x مع `openssl`
- Composer
- MySQL 5.6+ أو MariaDB

#### التثبيت
1. `composer install`
2. `cp .env.example .env` ثم ضبط `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, وتشغيل `php artisan key:generate`.
3. *(اختياري)* ضبط متغيرات `.env` الأخرى (cache، filesystems، queue، البث اللحظي، الإشعارات...).
4. `php artisan migrate --seed`
5. إنشاء مستخدم للمصادقة الأساسية عبر `php artisan tinker`.

#### التشغيل والمعمارية
واجهة الويب والـ API والهيكل الداخلي (المسارات، الميدلوير، وحدات التحكم، DTO mapper، Blade view، الهجرات، seeds) مماثلة لإصدار 5.4 مع اختلاف إصدار Laravel.

#### الاختبارات والملاحظات
نفس أوامر الفحص وطلبات curl، مع إعادة حساب الإجماليات، ودعم PascalCase أو snake_case، وخنق 60 طلب/دقيقة، ومفاتيح أجنبية InnoDB، وتحضير الإشعارات والبث.

## 2016-02-15 | 1afb2d4

### نظام الفوترة Laravel 5.2
تطبيق Laravel 5.2 (PHP >= 7.0.0) يعيد بناء API الفوترة والواجهة.

- خطوات التثبيت: `composer install`, إعداد `.env`, `php artisan key:generate`, `php artisan migrate --seed`, إنشاء مستخدم عبر `tinker`.
- التشغيل وواجهات REST والبنية الداخلية، وأوامر الاختبار والملاحظات هي نفسها تقريبًا لإصدار 5.3.

## 2015-09-16 | 3d5f1d1

### نظام الفوترة Laravel 5.1 LTS
إصدار Laravel 5.1 LTS (PHP >= 5.5.9) للـ API والواجهة.

- اتبع نفس تعليمات التثبيت والتشغيل واختبارات REST كما في الإصدارات الأحدث مع مراعاة متطلبات Laravel 5.1.

## 2015-03-10 | 50a787f

### نظام الفوترة Laravel 5.0
أول تنفيذ باستخدام Laravel 5.0 (PHP 5.6) لواجهة الفوترة وAPI.

- نفس نمط التثبيت (`composer install`, `.env`, `php artisan key:generate`, الهجرات، seed، إنشاء مستخدم للمصادقة)، ونفس قائمة واجهات REST والبنية والأدوات والملاحظات.
