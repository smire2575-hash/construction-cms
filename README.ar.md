<div align="center">

<img src="assets/banner.svg" alt="CMS — نظام إدارة البناء" width="100%">

**نظام ERP لشركات البناء: المبيعات والمخزون والمحاسبة والمشاريع والموظفون وغيرها، في مكان واحد.**

[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/smire2575-hash/construction-cms)
![Version](https://img.shields.io/badge/version-0.1.0-f97316?style=for-the-badge)
![Status](https://img.shields.io/badge/الحالة-قيد_التطوير-fbbf24?style=for-the-badge)

![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

<img src="assets/headings/ar-01.svg" alt="🌍 اقرأ بلغتك" height="52">

[🇬🇧 **English**](README.md) &nbsp;|&nbsp; [🇸🇴 **Soomaali**](README.so.md) &nbsp;|&nbsp; [🇸🇦 **العربية**](README.ar.md)

</div>

<div dir="rtl">

---

<img src="assets/headings/ar-02.svg" alt="📖 نبذة" height="76">

**CMS (نظام إدارة البناء)** هو **نظام ERP لشركات البناء** مبني بـ React. يضم **24 وحدة** ولوحة تحكم ونماذج وجداول قابلة للبحث وتصدير CSV، ويعمل بوضعين: **الشركة** و**المدير العام (Super Admin)**.

توفر **واجهة PHP** مع قاعدة بيانات **MySQL** تسجيل الدخول وحفظ البيانات والتحكم في وصول كل شركة: يتم التحقق من كل طلب بأن المستخدم عضو في الشركة وأن الوحدة مفعّلة. وبدون إعداد الواجهة يعمل التطبيق في **وضع تجريبي داخل المتصفح فقط**.

---

<img src="assets/headings/ar-03.svg" alt="🧩 الوحدات الـ 24" height="76">

| 🤝 التواصل والعمل | 💰 المبيعات والمالية | 📦 العمليات والمخزون | 🏢 الإدارة والخدمات |
|---|---|---|---|
| 💬 المناقشات | 👥 جهات الاتصال | 📁 المشاريع | 👷 الموظفون |
| 📅 التقويم | 🎯 إدارة العملاء CRM | 🗓️ التخطيط | 🧾 المصروفات |
| ⏰ المواعيد | 🛒 المبيعات | 📋 الاستبيانات | 📱 واتساب |
| ✅ المهام | 📊 لوحات المعلومات | 🚚 المشتريات | 🧩 التطبيقات |
| 📚 المعرفة | 🖥️ نقطة البيع | 📦 المخزون | ⚙️ الإعدادات |
| ✍️ التوقيع | 📒 المحاسبة | 🏷️ الباركود | 📄 المستندات |

---

<img src="assets/headings/ar-04.svg" alt="✨ المزايا" height="76">

<img src="assets/headings/ar-05.svg" alt="🏢 الشركات والصلاحيات" height="52">
- 🔐 التسجيل وتسجيل الدخول بالبريد الإلكتروني وكلمة المرور (PHP، كلمات مرور مشفرة، رموز دخول تنتهي صلاحيتها)
- 🏗️ إنشاء شركة وإدارة ملفها وفروعها والوحدات المتاحة لها
- 🎁 يحصل مالك أول شركة على **فترة تجريبية لمدة 14 يومًا** لجميع الوحدات الـ 24
- 👑 أدوات **المدير العام**: قائمة الشركات وإعدادات المنصة وأسعار الوحدات

<img src="assets/headings/ar-06.svg" alt="💰 المبيعات والمخزون" height="52">
- 🛒 تُسجَّل كل عملية بيع عبر واجهة PHP في **معاملة MySQL واحدة**: تقفل المنتج وتتحقق من المخزون وتخصمه وتحفظ البيع
- 📦 المنتجات والمخزون والمشتريات والمصروفات
- 🖥️ نقطة بيع تجريبية
- 📒 المحاسبة: عرض الأرباح والخسائر وقيد يومية لكل عملية بيع

<img src="assets/headings/ar-07.svg" alt="📊 البيانات والتقارير" height="52">
- 📈 لوحة تحكم بمؤشرات أداء ورسوم بيانية
- 🔎 جداول قابلة للبحث و**تصدير CSV**
- ✅ المهام وجهات الاتصال والموظفون والفروع وسجلات لكل وحدة

<img src="assets/headings/ar-08.svg" alt="🔒 الأمان" height="52">
- 🛡️ **عزل الشركات**: لا تعيد الواجهة إلا بيانات الشركات التي ينتمي إليها المستخدم والوحدات المفعّلة
- 🔑 تُحفظ كلمات المرور باستخدام `password_hash`، وتُخزَّن رموز الدخول مشفرة وتنتهي صلاحيتها
- 🧱 جميع استعلامات SQL تستخدم العبارات المُعدّة (prepared statements)

---

<img src="assets/headings/ar-09.svg" alt="🛠️ التقنيات المستخدمة" height="76">

| الطبقة | التقنية |
|---|---|
| 🎨 الواجهة | React 19، Vite، أيقونات Lucide |
| 🗄️ قاعدة البيانات | MySQL / MariaDB (XAMPP) |
| ⚙️ واجهة الخادم | PHP 8 (`backend-php/index.php`) |
| 💾 الوضع التجريبي | `localStorage` في المتصفح |

---

<img src="assets/headings/ar-10.svg" alt="🚀 التشغيل محليًا" height="76">

</div>

```powershell
npm install
npm run dev
```

<div dir="rtl">

افتح 👈 http://localhost:5174/

---

<img src="assets/headings/ar-11.svg" alt="🔌 ربط PHP و MySQL" height="76">

**المتطلبات:** [XAMPP](https://www.apachefriends.org/) (PHP 8 + MySQL) و Node.js.

1. ▶️ افتح **XAMPP Control Panel** وشغّل **MySQL**.
2. 🗄️ أنشئ قاعدة البيانات والجداول:

</div>

```powershell
C:\xampp\php\php.exe backend-php\install.php
```

<div dir="rtl">

3. 👑 (اختياري) أنشئ حساب المدير العام:

</div>

```powershell
C:\xampp\php\php.exe backend-php\install.php admin you@example.com "YourStrongPassword" "Your Name"
```

<div dir="rtl">

4. ⚙️ انسخ `.env.example` إلى `.env.local` (يحتوي على `VITE_API_URL=/api`). إذا كان مستخدم MySQL أو كلمة مروره مختلفين عن إعداد XAMPP الافتراضي، انسخ `backend-php/.env.example` إلى `backend-php/.env` وعدّله.
5. 🚀 شغّل واجهة PHP والموقع في نافذتين:

</div>

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 backend-php\index.php
```

```powershell
npm run dev
```

<div dir="rtl">

6. 🌐 افتح http://localhost:5174/ وأنشئ حسابًا وسجّل الدخول ثم أنشئ شركتك الأولى.

---

<img src="assets/headings/ar-12.svg" alt="💾 الوضع التجريبي" height="76">

عند غياب `VITE_API_URL` تُحفظ البيانات التجريبية في `localStorage` لهذا المتصفح. لا تتم مشاركتها بين المستخدمين أو الأجهزة، وهي **ليست** حدًا أمنيًا. يمكنك حذفها من إعدادات بيانات الموقع في المتصفح.

---

<img src="assets/headings/ar-13.svg" alt="🚧 خطة التطوير" height="76">

- [x] 🔐 تسجيل الدخول والتسجيل عبر PHP
- [x] 🏢 الشركات وصلاحيات الوحدات وإعدادات المنصة
- [x] 🛒 بيع في معاملة واحدة مع خصم المخزون
- [x] 💾 حفظ المنتجات وجهات الاتصال والمبيعات والمشتريات والمصروفات والمهام والموظفين والفروع في MySQL
- [ ] 📄 شاشة رفع المستندات
- [ ] 💳 الفوترة ومعالجة المدفوعات
- [ ] ✉️ دعوات الموظفين وواجهة صلاحيات كاملة
- [ ] 📒 دفتر الأستاذ والتقارير المحاسبية الكاملة

</div>

---

<div align="center">

👷 من تطوير **Saciid Mire** · [**@smire2575-hash**](https://github.com/smire2575-hash)

[🇬🇧 English](README.md) · [🇸🇴 Soomaali](README.so.md) · [🇸🇦 العربية](README.ar.md)

</div>
