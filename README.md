<div align="center">

<img src="assets/banner.svg" alt="CMS — Construction Management System" width="100%">

**A construction-company ERP: sales, inventory, accounting, projects, employees and more, in one place.**

[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/smire2575-hash/construction-cms)
![Version](https://img.shields.io/badge/version-0.1.0-f97316?style=for-the-badge)
![Status](https://img.shields.io/badge/status-in_development-fbbf24?style=for-the-badge)

![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Supabase](https://img.shields.io/badge/Supabase-3FCF8E?style=flat-square&logo=supabase&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

<img src="assets/headings/en-01.svg" alt="🌍 Read in your language" height="52">

[🇬🇧 **English**](README.md) &nbsp;|&nbsp; [🇸🇴 **Soomaali**](README.so.md) &nbsp;|&nbsp; [🇸🇦 **العربية**](README.ar.md)

</div>

---

<img src="assets/headings/en-02.svg" alt="📖 About" height="76">

**CMS (Construction Management System)** is a React **ERP for construction companies**. It has **24 modules**, a dashboard, forms, searchable tables, CSV export, and two modes: **Company** and **Super Admin**.

**Supabase** provides login, the PostgreSQL database, per-company data access (row-level security) and private file storage. Without Supabase settings, the app runs in a **browser-only demo mode**.

---

<img src="assets/headings/en-03.svg" alt="🧩 The 24 Modules" height="76">

| 🤝 Communication & Work | 💰 Sales & Finance | 📦 Operations & Stock | 🏢 Management & Services |
|---|---|---|---|
| 💬 Discuss | 👥 Contacts | 📁 Project | 👷 Employees |
| 📅 Calendar | 🎯 CRM | 🗓️ Planning | 🧾 Expenses |
| ⏰ Appointments | 🛒 Sales | 📋 Surveys | 📱 WhatsApp |
| ✅ To-do | 📊 Dashboards | 🚚 Purchase | 🧩 Apps |
| 📚 Knowledge | 🖥️ Point of Sale | 📦 Inventory | ⚙️ Settings |
| ✍️ Sign | 📒 Accounting | 🏷️ Barcode | 📄 Documents |

---

<img src="assets/headings/en-04.svg" alt="✨ Features" height="76">

<img src="assets/headings/en-05.svg" alt="🏢 Companies & Access" height="52">
- 🔐 Email and password registration and login (Supabase Auth)
- 🏗️ Create a company, manage its profile, branches and module access
- 🎁 The first company owner gets a **14-day trial** of all 24 modules
- 👑 **Super Admin** tools: company list, platform settings and module prices

<img src="assets/headings/en-06.svg" alt="💰 Sales & Stock" height="52">
- 🛒 Sales are recorded by a PostgreSQL function that checks stock, deducts it and saves the sale **in one transaction**
- 📦 Products, stock, purchases and expenses
- 🖥️ Point of Sale demo checkout
- 📒 Accounting: profit and loss view and a journal entry for each sale

<img src="assets/headings/en-07.svg" alt="📊 Data & Reports" height="52">
- 📈 Dashboard with KPIs and charts
- 🔎 Searchable tables and **CSV export**
- ✅ Tasks, contacts, employees, branches and records for every module

<img src="assets/headings/en-08.svg" alt="🔒 Security" height="52">
- 🛡️ **Row-level security**: each user sees only the companies they belong to and the modules they can use
- 🗄️ Private file storage bucket
- 🚫 No `service_role` key is ever placed in the frontend

---

<img src="assets/headings/en-09.svg" alt="🛠️ Tech Stack" height="76">

| Layer | Technology |
|---|---|
| 🎨 Frontend | React 19, Vite, Lucide icons |
| 🗄️ Database & Auth | Supabase (PostgreSQL, Auth, Storage, RLS) |
| ⚙️ Backend API | Node.js (`CMS_System_Project_Expanded_v0.3/backend`) |
| 💾 Demo mode | Browser `localStorage` |

---

<img src="assets/headings/en-10.svg" alt="🚀 Run Locally" height="76">

```powershell
npm install
npm run dev
```

Open 👉 http://localhost:5174/

---

<img src="assets/headings/en-11.svg" alt="🔌 Connect Supabase" height="76">

1. 🆕 Create a Supabase project.
2. 🗄️ In the Supabase **SQL Editor**, run the full [`supabase/schema.sql`](./supabase/schema.sql). It creates the tables, functions, row-level security policies, starter module prices and the private storage bucket. Running it again updates the policies and keeps existing data.
3. 🔗 In **Authentication → URL Configuration**, add `http://localhost:5174` and `http://127.0.0.1:5174` as redirect URLs.
4. 🔑 Copy `.env.example` to `.env.local` and set the project URL and the **publishable** key. Never put a `service_role` key in frontend variables.
5. ▶️ Restart `npm run dev`, create an account, sign in and create your first company.

👑 To give a trusted account Super Admin tools, set its `profiles.is_platform_admin` to `true` in the SQL Editor.

---

<img src="assets/headings/en-12.svg" alt="💾 Demo Mode" height="76">

When the Supabase variables are missing, demo data is saved in this browser's `localStorage`. It is not shared between users or devices, and it is **not** a security boundary. Clear it from your browser's site-data settings.

---

<img src="assets/headings/en-13.svg" alt="🚧 Roadmap" height="76">

- [x] 🔐 Supabase login and registration
- [x] 🏢 Companies, module access and platform settings
- [x] 🛒 Atomic sales with stock deduction
- [x] 💾 Supabase storage for products, contacts, sales, purchases, expenses, tasks, employees and branches
- [ ] 📄 Document upload screen
- [ ] 💳 Billing and payment processing
- [ ] ✉️ Employee invitations and full permissions UI
- [ ] 📒 Full accounting ledger and reports

---

<div align="center">

👷 Built by **Saciid Mire** · [**@smire2575-hash**](https://github.com/smire2575-hash)

[🇬🇧 English](README.md) · [🇸🇴 Soomaali](README.so.md) · [🇸🇦 العربية](README.ar.md)

</div>
