<div align="center">

<img src="assets/banner.svg" alt="CMS — Nidaamka Maamulka Dhismaha" width="100%">

**ERP loogu talagalay shirkadaha dhismaha: iibka, kaydka, xisaabaadka, mashaariicda, shaqaalaha iyo wax badan, hal meel.**

[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/smire2575-hash/construction-cms)
![Version](https://img.shields.io/badge/version-0.1.0-f97316?style=for-the-badge)
![Status](https://img.shields.io/badge/xaaladda-horumar_ku_jira-fbbf24?style=for-the-badge)

![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Supabase](https://img.shields.io/badge/Supabase-3FCF8E?style=flat-square&logo=supabase&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

<img src="assets/headings/so-01.svg" alt="🌍 Ku akhri luqaddaada" height="52">

[🇬🇧 **English**](README.md) &nbsp;|&nbsp; [🇸🇴 **Soomaali**](README.so.md) &nbsp;|&nbsp; [🇸🇦 **العربية**](README.ar.md)

</div>

---

<img src="assets/headings/so-02.svg" alt="📖 Ku saabsan" height="76">

**CMS (Construction Management System)** waa **ERP loogu talagalay shirkadaha dhismaha** oo lagu dhisay React. Wuxuu leeyahay **24 module**, dashboard, foomam, jadwalo la raadin karo, CSV export iyo laba hab: **Shirkad** iyo **Super Admin**.

**Supabase** ayaa bixiya login-ka, database-ka PostgreSQL, xakamaynta xogta shirkad kasta (row-level security) iyo kaydinta faylasha gaarka ah. Haddii Supabase aan la xirin, app-ku wuxuu ku shaqeeyaa **demo mode** oo browser-ka oo keliya ah.

---

<img src="assets/headings/so-03.svg" alt="🧩 24-ka Module" height="76">

| 🤝 Xiriirka & Shaqada | 💰 Iibka & Maaliyadda | 📦 Hawlgalka & Kaydka | 🏢 Maamulka & Adeegyada |
|---|---|---|---|
| 💬 Discuss (wada-hadal) | 👥 Contacts (xiriirro) | 📁 Project (mashruuc) | 👷 Employees (shaqaale) |
| 📅 Calendar (jadwal) | 🎯 CRM | 🗓️ Planning (qorshayn) | 🧾 Expenses (kharash) |
| ⏰ Appointments (ballan) | 🛒 Sales (iib) | 📋 Surveys (sahan) | 📱 WhatsApp |
| ✅ To-do (hawlo) | 📊 Dashboards | 🚚 Purchase (iibsasho) | 🧩 Apps |
| 📚 Knowledge (aqoon) | 🖥️ Point of Sale | 📦 Inventory (kayd) | ⚙️ Settings (dejin) |
| ✍️ Sign (saxiix) | 📒 Accounting (xisaab) | 🏷️ Barcode | 📄 Documents (dukumentiyo) |

---

<img src="assets/headings/so-04.svg" alt="✨ Waxa Uu Qabto" height="76">

<img src="assets/headings/so-05.svg" alt="🏢 Shirkadaha & Gelitaanka" height="52">
- 🔐 Is-diiwaangelin iyo login email iyo password ah (Supabase Auth)
- 🏗️ Samee shirkad, maamul profile-keeda, laamaheeda iyo module-yada ay isticmaali karto
- 🎁 Milkiilaha shirkadda ugu horreysa wuxuu helaa **14 maalmood oo tijaabo ah** oo 24-ka module oo dhan ah
- 👑 Qalabka **Super Admin**: liiska shirkadaha, dejinta platform-ka iyo qiimaha module-yada

<img src="assets/headings/so-06.svg" alt="💰 Iibka & Kaydka" height="52">
- 🛒 Iib kasta waxaa diiwaangeliya function PostgreSQL ah oo hubiya kaydka, ka jara, oo iibka kaydiya **hal transaction gudihiis**
- 📦 Alaab, kayd, iibsasho iyo kharashyo
- 🖥️ Demo Point of Sale (lacag-qaadasho)
- 📒 Xisaabaad: faa'iido iyo khasaare iyo journal entry iib kasta

<img src="assets/headings/so-07.svg" alt="📊 Xogta & Warbixinnada" height="52">
- 📈 Dashboard leh KPI iyo jaantusyo
- 🔎 Jadwalo la raadin karo iyo **CSV export**
- ✅ Hawlo, xiriirro, shaqaale, laamo iyo diiwaanno module kasta

<img src="assets/headings/so-08.svg" alt="🔒 Ammaanka" height="52">
- 🛡️ **Row-level security**: isticmaale kastaa wuxuu arkaa oo keliya shirkadaha uu ka tirsan yahay iyo module-yada loo oggol yahay
- 🗄️ Kayd faylal gaar ah (private bucket)
- 🚫 Furaha `service_role` weligiis lama geliyo frontend-ka

---

<img src="assets/headings/so-09.svg" alt="🛠️ Tiknoolajiyada" height="76">

| Qaybta | Tiknoolajiyada |
|---|---|
| 🎨 Frontend | React 19, Vite, Lucide icons |
| 🗄️ Database & Login | Supabase (PostgreSQL, Auth, Storage, RLS) |
| ⚙️ Backend API | Node.js (`CMS_System_Project_Expanded_v0.3/backend`) |
| 💾 Demo mode | `localStorage` ee browser-ka |

---

<img src="assets/headings/so-10.svg" alt="🚀 Ku Shid Kombiyuutarkaaga" height="76">

```powershell
npm install
npm run dev
```

Fur 👉 http://localhost:5174/

---

<img src="assets/headings/so-11.svg" alt="🔌 Ku Xir Supabase" height="76">

1. 🆕 Samee project Supabase ah.
2. 🗄️ Supabase **SQL Editor**-ka ku shid faylka [`supabase/schema.sql`](./supabase/schema.sql) oo dhan. Wuxuu sameeyaa jadwalada, functions-ka, xeerarka row-level security, qiimaha bilowga ee module-yada iyo kaydka faylasha. Haddii mar kale la shido, xeerarka ayuu cusbooneysiiyaa, xogta jirtana wuu ilaaliyaa.
3. 🔗 **Authentication → URL Configuration**, ku dar `http://localhost:5174` iyo `http://127.0.0.1:5174` sidii redirect URLs.
4. 🔑 `.env.example` u koobi `.env.local`, kadib geli URL-ka project-ka iyo furaha **publishable**. Furaha `service_role` weligaa ha gelin frontend-ka.
5. ▶️ Dib u shid `npm run dev`, samee account, gal, kadib samee shirkaddaada ugu horreysa.

👑 Si account la isku halleyn karo loo siiyo qalabka Super Admin, SQL Editor-ka ka dhig `profiles.is_platform_admin = true`.

---

<img src="assets/headings/so-12.svg" alt="💾 Demo Mode" height="76">

Marka Supabase aan la dejin, xogta demo-ga waxay ku kaydsantaa `localStorage` ee browser-kan. Lama wadaago isticmaaleyaal ama qalab kale, mana aha ilaalin ammaan. Waxaad ka tirtiri kartaa dejinta xogta bogga (site data) ee browser-kaaga.

---

<img src="assets/headings/so-13.svg" alt="🚧 Qorshaha Horumarka" height="76">

- [x] 🔐 Login iyo is-diiwaangelin Supabase
- [x] 🏢 Shirkado, gelitaanka module-yada iyo dejinta platform-ka
- [x] 🛒 Iib hal transaction ah oo kaydka ka jara
- [x] 💾 Kaydinta Supabase: alaab, xiriirro, iib, iibsasho, kharash, hawlo, shaqaale iyo laamo
- [ ] 📄 Shaashadda soo gelinta dukumentiyada
- [ ] 💳 Biilal iyo lacag-bixin
- [ ] ✉️ Martiqaadka shaqaalaha iyo shaashadda oggolaanshaha oo dhammaystiran
- [ ] 📒 Buugga xisaabaadka iyo warbixinno dhammaystiran

---

<div align="center">

👷 Waxaa dhisay **Saciid Mire** · [**@smire2575-hash**](https://github.com/smire2575-hash)

[🇬🇧 English](README.md) · [🇸🇴 Soomaali](README.so.md) · [🇸🇦 العربية](README.ar.md)

</div>
