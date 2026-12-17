<div align="center">

<img src="assets/banner.svg" alt="CMS — نظام إدارة البناء" width="100%">

**نظام ERP لشركات البناء: المبيعات والمخزون والمحاسبة والمشاريع والموظفون وغيرها، في مكان واحد.**

[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/smire2575-hash/construction-cms)
![Version](https://img.shields.io/badge/version-0.1.0-f97316?style=for-the-badge)
![Status](https://img.shields.io/badge/الحالة-قيد_التطوير-fbbf24?style=for-the-badge)

![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Supabase](https://img.shields.io/badge/Supabase-3FCF8E?style=flat-square&logo=supabase&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

<img src="assets/headings/ar-01.svg" alt="🌍 اقرأ بلغتك" height="52">

[🇬🇧 **English**](README.md) &nbsp;|&nbsp; [🇸🇴 **Soomaali**](README.so.md) &nbsp;|&nbsp; [🇸🇦 **العربية**](README.ar.md)

</div>

<div dir="rtl">

---

<img src="assets/headings/ar-02.svg" alt="📖 نبذة" height="76">

**CMS (نظام إدارة البناء)** هو **نظام ERP لشركات البناء** مبني بـ React. يضم **24 وحدة** ولوحة تحكم ونماذج وجداول قابلة للبحث وتصدير CSV، ويعمل بوضعين: **الشركة** و**المدير العام (Super Admin)**.

توفر **Supabase** تسجيل الدخول وقاعدة بيانات PostgreSQL والتحكم في وصول كل شركة إلى بياناتها (Row-Level Security) وتخزين الملفات الخاص. وبدون إعدادات Supabase يعمل التطبيق في **وضع تجريبي داخل المتصفح فقط**.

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
- 🔐 التسجيل وتسجيل الدخول بالبريد الإلكتروني وكلمة المرور (Supabase Auth)
- 🏗️ إنشاء شركة وإدارة ملفها وفروعها والوحدات المتاحة لها
- 🎁 يحصل مالك أول شركة على **فترة تجريبية لمدة 14 يومًا** لجميع الوحدات الـ 24
- 👑 أدوات **المدير العام**: قائمة الشركات وإعدادات المنصة وأسعار الوحدات

<img src="assets/headings/ar-06.svg" alt="💰 المبيعات والمخزون" height="52">
- 🛒 تُسجَّل كل عملية بيع عبر دالة PostgreSQL تتحقق من المخزون وتخصمه وتحفظ البيع **في معاملة واحدة**
- 📦 المنتجات والمخزون والمشتريات والمصروفات
- 🖥️ نقطة بيع تجريبية
- 📒 المحاسبة: عرض الأرباح والخسائر وقيد يومية لكل عملية بيع

<img src="assets/headings/ar-07.svg" alt="📊 البيانات والتقارير" height="52">
- 📈 لوحة تحكم بمؤشرات أداء ورسوم بيانية
- 🔎 جداول قابلة للبحث و**تصدير CSV**
- ✅ المهام وجهات الاتصال والموظفون والفروع وسجلات لكل وحدة

<img src="assets/headings/ar-08.svg" alt="🔒 الأمان" height="52">
- 🛡️ **أمان على مستوى الصفوف**: يرى كل مستخدم الشركات التي ينتمي إليها والوحدات المسموح بها فقط
- 🗄️ مساحة تخزين خاصة للملفات
- 🚫 لا يوضع مفتاح `service_role` في الواجهة الأمامية أبدًا

---

<img src="assets/headings/ar-09.svg" alt="🛠️ التقنيات المستخدمة" height="76">

| الطبقة | التقنية |
|---|---|
| 🎨 الواجهة | React 19، Vite، أيقونات Lucide |
| 🗄️ قاعدة البيانات والدخول | Supabase (PostgreSQL، Auth، Storage، RLS) |
| ⚙️ واجهة الخادم | Node.js (`CMS_System_Project_Expanded_v0.3/backend`) |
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

<img src="assets/headings/ar-11.svg" alt="🔌 ربط Supabase" height="76">

1. 🆕 أنشئ مشروعًا على Supabase.
2. 🗄️ في **SQL Editor** شغّل الملف الكامل [`supabase/schema.sql`](./supabase/schema.sql). يُنشئ الجداول والدوال وسياسات الأمان وأسعار الوحدات الأولية ومساحة التخزين الخاصة. إعادة تشغيله تحدّث السياسات وتحافظ على البيانات الموجودة.
3. 🔗 في **Authentication → URL Configuration** أضف `http://localhost:5174` و `http://127.0.0.1:5174` كعناوين إعادة توجيه.
4. 🔑 انسخ `.env.example` إلى `.env.local` وضع رابط المشروع والمفتاح **العام (publishable)**. لا تضع مفتاح `service_role` في متغيرات الواجهة أبدًا.
5. ▶️ أعد تشغيل `npm run dev`، وأنشئ حسابًا، وسجّل الدخول، ثم أنشئ شركتك الأولى.

👑 لمنح حساب موثوق أدوات المدير العام، اجعل `profiles.is_platform_admin = true` من SQL Editor.

---

<img src="assets/headings/ar-12.svg" alt="💾 الوضع التجريبي" height="76">

عند غياب متغيرات Supabase تُحفظ البيانات التجريبية في `localStorage` لهذا المتصفح. لا تتم مشاركتها بين المستخدمين أو الأجهزة، وهي **ليست** حدًا أمنيًا. يمكنك حذفها من إعدادات بيانات الموقع في المتصفح.

---

<img src="assets/headings/ar-13.svg" alt="🚧 خطة التطوير" height="76">

- [x] 🔐 تسجيل الدخول والتسجيل عبر Supabase
- [x] 🏢 الشركات وصلاحيات الوحدات وإعدادات المنصة
- [x] 🛒 بيع في معاملة واحدة مع خصم المخزون
- [x] 💾 حفظ المنتجات وجهات الاتصال والمبيعات والمشتريات والمصروفات والمهام والموظفين والفروع في Supabase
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
