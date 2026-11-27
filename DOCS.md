# دليل التشغيل والتوثيق الكامل — نظام إدارة الفنادق والرحلات السياحية (SafarStay)

نظام ويب متكامل (Full-Stack) مبني باستخدام **Laravel 12** وقاعدة بيانات **MySQL** و **Tailwind CSS**، يدعم اللغتين **العربية (RTL)** و **الإنجليزية (LTR)** بشكل كامل، ويعمل على الهواتف وأجهزة الكمبيوتر.

---

## 1. مميزات النظام المنفذة (Features)

1. **واجهة العملاء (Customer Storefront):**
   - استعراض الفنادق والغرف والأسعار والخصومات ومعرض الصور.
   - بحث متقدم وتصفية حسب المدينة/الدولة، التقييم (النجوم)، التواريخ، وعدد النزلاء.
   - فحص التوافر الفعلي للغرف في التواريخ المختارة لمنع الحجز المزدوج (Overbooking).
2. **حجز الرحلات السياحية (Tours):**
   - عرض الرحلات، برنامج الرحلة اليومي، المشمولات، ومعرض الصور.
   - اختيار موعد انطلاق مجدول أو تاريخ مخصص مع حساب المقاعد المتبقية والسعر الإجمالي تلقائياً.
3. **حساب العميل (Customer Account):**
   - تسجيل حساب جديد، تسجيل الدخول، تحديث البيانات وتغيير كلمة المرور واللغة المفضلة.
   - متابعة جميع الحجوزات، عرض وطباعة الفاتورة/الإيصال، وإلغاء الحجز إلكترونياً وفق سياسة الإلغاء (مع استرداد تلقائي للمبالغ المدفوعة).
4. **نظام الدفع (Payments):**
   - دفع بالبطاقة البنكية أو المحفظة الإلكترونية (تأكيد فوري للحجز) أو التحويل البنكي / الدفع عند الوصول (قيد التحصيل).
   - سجل معاملات كامل برقم مرجعي (`transaction_reference`) ومتابعة حالة كل دفعة (`pending`, `paid`, `failed`, `refunded`).
5. **لوحة تحكم الإدارة (Admin Dashboard - `/admin`):**
   - إحصائيات فورية للإيرادات والحجوزات والفنادق والغرف والرحلات والعملاء.
   - إدارة كاملة (CRUD + رفع صور) للفنادق، الغرف، الرحلات السياحية، ومواعيد انطلاق الرحلات.
   - إدارة الأسعار والخصومات المركزية للغرف والرحلات (`/admin/pricing`).
   - إدارة الحجوزات وتغيير حالاتها، إدارة المدفوعات (تأكيد التحصيل / الاسترداد)، وإدارة العملاء (تفعيل / إيقاف الحساب).
6. **الأمان (Security):**
   - فصل صلاحيات العملاء عن الإدارة عبر Middleware (`admin`, `active`) وPolicies (`BookingPolicy`).
   - حماية CSRF، تشفير كلمات المرور بـ Bcrypt، Rate Limiting لتسجيل الدخول، والتحقق الصارم من المدخلات.

---

## 2. تصميم قاعدة البيانات (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : places
    USERS ||--o{ PAYMENTS : makes
    HOTELS ||--o{ HOTEL_IMAGES : has
    HOTELS ||--o{ ROOMS : contains
    HOTELS ||--o{ BOOKINGS : receives
    ROOMS ||--o{ BOOKINGS : reserved_in
    TOURS ||--o{ TOUR_IMAGES : has
    TOURS ||--o{ TOUR_SCHEDULES : schedules
    TOURS ||--o{ BOOKINGS : booked_in
    TOUR_SCHEDULES ||--o{ BOOKINGS : assigned_to
    BOOKINGS ||--o{ PAYMENTS : paid_via

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        enum role "customer | admin"
        string preferred_locale "ar | en"
        string country
        boolean is_active
    }

    HOTELS {
        bigint id PK
        string slug UK
        string name_en
        string name_ar
        string city_en
        string city_ar
        string country_en
        string country_ar
        tinyint star_rating
        string cover_image
        json amenities
        int free_cancellation_hours
        boolean is_active
    }

    HOTEL_IMAGES {
        bigint id PK
        bigint hotel_id FK
        string image_path
        smallint sort_order
    }

    ROOMS {
        bigint id PK
        bigint hotel_id FK
        string name_en
        string name_ar
        string room_type
        decimal price_per_night
        tinyint discount_percent
        tinyint max_guests
        smallint total_units
        boolean is_active
    }

    TOURS {
        bigint id PK
        string slug UK
        string title_en
        string title_ar
        string destination_en
        string destination_ar
        string category
        smallint duration_days
        decimal price_per_person
        tinyint discount_percent
        smallint max_travelers
        int free_cancellation_hours
        boolean is_active
    }

    TOUR_IMAGES {
        bigint id PK
        bigint tour_id FK
        string image_path
        smallint sort_order
    }

    TOUR_SCHEDULES {
        bigint id PK
        bigint tour_id FK
        date departure_date
        smallint total_seats
        decimal price_override
        boolean is_active
    }

    BOOKINGS {
        bigint id PK
        string booking_reference UK
        bigint user_id FK
        enum booking_type "hotel | tour"
        bigint hotel_id FK
        bigint room_id FK
        bigint tour_id FK
        bigint tour_schedule_id FK
        date check_in_date
        date check_out_date
        date tour_date
        smallint guests_count
        smallint rooms_count
        decimal total_amount
        enum status "pending | confirmed | cancelled | completed"
        timestamp free_cancel_until
    }

    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        bigint user_id FK
        string transaction_reference UK
        enum payment_method "card | bank_transfer | cash_on_arrival | wallet"
        decimal amount
        enum status "pending | paid | failed | refunded"
        timestamp paid_at
        timestamp refunded_at
    }
```

---

## 3. طريقة تشغيل المشروع من الصفر (حتى لو جهازك لا يحتوي على PHP أو MySQL)

اتبع هذه الخطوات بالترتيب على نظام **Windows**:

### الخطوة 1: تثبيت PHP و MySQL عبر XAMPP (أو Laragon)
إذا لم يكن لديك PHP أو MySQL مثبتين على جهازك:
1. قم بتحميل برنامج **XAMPP** (إصدار PHP 8.2 أو أحدث) من الموقع الرسمي:
   - https://www.apachefriends.org/download.html
2. شغّل ملف التثبيت وثبّت البرنامج في المسار الافتراضي `C:\xampp` (تأكد من تحديد **MySQL** و **phpMyAdmin** أثناء التثبيت).
3. بعد انتهاء التثبيت، افتح **XAMPP Control Panel**:
   - اضغط **Start** بجانب **Apache** (إذا أردت استخدام phpMyAdmin).
   - اضغط **Start** بجانب **MySQL** وتأكد أنه تحول للون الأخضر (يعمل على المنفذ `3306`).
4. **(مهم ليعمل أمر `php` من أي مكان في Terminal):**
   - ابحث في قائمة Start عن: `Edit the system environment variables` (تعديل متغيرات بيئة النظام).
   - اضغط **Environment Variables**.
   - في قسم **System variables** اختر **Path** واضغط **Edit** ثم **New** وأضف:
     - `C:\xampp\php`
     - `C:\xampp\mysql\bin`
   - اضغط OK وأعد فتح نافذة PowerShell أو CMD جديدة، ثم تأكد بالكتابة:
     ```powershell
     php -v
     mysql --version
     ```

> **ملاحظة:** تأكد في ملف `C:\xampp\php\php.ini` أن الأسطر التالية غير مسبوقة بفاصلة منقوطة `;`:
> `extension=pdo_mysql` و `extension=mysqli` و `extension=mbstring` و `extension=openssl` و `extension=fileinfo` و `extension=zip`

---

### الخطوة 2: تثبيت Composer (مدير حزم PHP)
1. حمّل **Composer-Setup.exe** لنظام Windows من:
   - https://getcomposer.org/download/
2. أثناء التثبيت سيطلب تحديد مسار `php.exe`؛ اختر `C:\xampp\php\php.exe`.
3. بعد التثبيت افتح Terminal جديد وتأكد من عمله:
   ```powershell
   composer --version
   ```

---

### الخطوة 3: تثبيت Node.js (لبناء ملفات Tailwind CSS / Vite)
1. حمّل إصدار **LTS** من:
   - https://nodejs.org/
2. ثبّته بالإعدادات الافتراضية، ثم تأكد من عمله:
   ```powershell
   node -v
   npm.cmd -v
   ```
   *(في PowerShell استخدم `npm.cmd` إذا ظهرت رسالة منع تشغيل السكربتات `.ps1`)*.

---

### الخطوة 4: إنشاء قاعدة البيانات MySQL
يمكنك إنشاء قاعدة البيانات بإحدى طريقتين:

**الطريقة أ (عبر phpMyAdmin بالمتصفح):**
1. افتح http://localhost/phpmyadmin
2. اضغط **New** (جديد) من القائمة الجانبية.
3. اكتب اسم القاعدة: `safar_stay`
4. اختر الترميز: `utf8mb4_unicode_ci` ثم اضغط **Create**.

**الطريقة ب (عبر سطر الأوامر CMD / PowerShell):**
```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS safar_stay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

---

### الخطوة 5: إعداد ملف البيئة `.env` وتشغيل المشروع
افتح Terminal داخل مجلد المشروع (`d:\kassem`):

1. **تثبيت مكتبات Laravel (إذا لم تكن مثبتة):**
   ```powershell
   composer install
   ```

2. **إنشاء ملف `.env` (إذا لم يكن موجوداً):**
   ```powershell
   copy .env.example .env
   ```
   وتأكد من إعدادات MySQL داخل `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=safar_stay
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(في XAMPP كلمة مرور `root` تكون فارغة افتراضياً).*

3. **توليد مفتاح التطبيق وربط مجلد التخزين:**
   ```powershell
   php artisan key:generate
   php artisan storage:link
   ```

4. **إنشاء الجداول في MySQL وتعبئة البيانات التجريبية:**
   ```powershell
   php artisan migrate --seed
   ```

5. **تثبيت حزم الواجهة وبناء ملفات CSS/JS:**
   ```powershell
   npm.cmd install
   npm.cmd run build
   ```

6. **تشغيل السيرفر المحلي:**
   ```powershell
   php artisan serve
   ```
   ثم افتح المتصفح على الرابط:
   **http://127.0.0.1:8000**

---

## 4. حسابات الدخول التجريبية (Demo Credentials)

| الدور | البريد الإلكتروني | كلمة المرور | رابط الوصول |
| :--- | :--- | :--- | :--- |
| **مدير النظام (Admin)** | `admin@safarstay.com` | `Admin@12345` | http://127.0.0.1:8000/admin |
| **عميل (Customer 1)** | `sara@example.com` | `Customer@12345` | http://127.0.0.1:8000/login |
| **عميل (Customer 2)** | `omar@example.com` | `Customer@12345` | http://127.0.0.1:8000/login |

---

## 5. تشغيل الاختبارات التلقائية (Automated Tests)

للتحقق من سلامة الحجز، منع الحجز المزدوج، الدفع، الإلغاء، وصلاحيات الإدارة:
```powershell
php artisan test
```

---

## 6. حل المشاكل الشائعة (Troubleshooting)

- **خطأ `SQLSTATE[HY000] [2002]` عند `migrate`:**
  تأكد أن خدمة **MySQL** تعمل في لوحة تحكم XAMPP وأن المنفذ هو `3306`.
- **خطأ `could not find driver`:**
  تأكد من تفعيل `extension=pdo_mysql` داخل ملف `C:\xampp\php\php.ini` ثم أعد تشغيل Terminal.
- **مشكلة `npm.ps1 cannot be loaded because running scripts is disabled`:**
  استخدم `npm.cmd install` و `npm.cmd run build` بدلاً من `npm`.
- **الصور المرفوعة لا تظهر:**
  نفّذ الأمر `php artisan storage:link` وتأكد أن `APP_URL` في `.env` يطابق الرابط الذي تفتح به الموقع (`http://127.0.0.1:8000`).

---

## 7. قائمة التحقق للنشر على سيرفر حقيقي (Production Deployment)

1. اضبط في `.env`:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://yourdomain.com`
   - كلمة مرور قوية لقاعدة بيانات MySQL.
2. نفّذ أوامر التحسين:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm run build
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. وجّه Document Root في Nginx/Apache إلى مجلد `public/`.
