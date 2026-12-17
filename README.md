<div align="center">

<img src="assets/banner.svg" alt="CMS — Construction Management System" width="100%">

**A construction-company ERP: sales, inventory, accounting, projects, employees and more, in one place.**

[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/smire2575-hash/construction-cms)
![Version](https://img.shields.io/badge/version-0.1.0-f97316?style=for-the-badge)
![Status](https://img.shields.io/badge/status-in_development-fbbf24?style=for-the-badge)

![React](https://img.shields.io/badge/React_19-20232A?style=flat-square&logo=react&logoColor=61DAFB)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?style=flat-square&logo=nodedotjs&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

<img src="assets/headings/en-01.svg" alt="🌍 Read in your language" height="52">

[🇬🇧 **English**](README.md) &nbsp;|&nbsp; [🇸🇴 **Soomaali**](README.so.md) &nbsp;|&nbsp; [🇸🇦 **العربية**](README.ar.md)

</div>

---

<img src="assets/headings/en-02.svg" alt="📖 About" height="76">

**CMS (Construction Management System)** is a React **ERP for construction companies**. It has **24 modules**, a dashboard, forms, searchable tables, CSV export, and two modes: **Company** and **Super Admin**.

A **PHP API** with a **MySQL** database provides login, data storage and per-company access control: every request is checked against the user's company membership and enabled modules. Without the API setting, the app runs in a **browser-only demo mode**.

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
- 🔐 Email and password registration and login (PHP, hashed passwords, expiring tokens)
- 🏗️ Create a company, manage its profile, branches and module access
- 🎁 The first company owner gets a **14-day trial** of all 24 modules
- 👑 **Super Admin** tools: company list, platform settings and module prices

<img src="assets/headings/en-06.svg" alt="💰 Sales & Stock" height="52">
- 🛒 Each sale is recorded by the PHP API in **one MySQL transaction**: it locks the product, checks stock, deducts it and saves the sale
- 📦 Products, stock, purchases and expenses
- 🖥️ Point of Sale demo checkout
- 📒 Accounting: profit and loss view and a journal entry for each sale

<img src="assets/headings/en-07.svg" alt="📊 Data & Reports" height="52">
- 📈 Dashboard with KPIs and charts
- 🔎 Searchable tables and **CSV export**
- ✅ Tasks, contacts, employees, branches and records for every module

<img src="assets/headings/en-08.svg" alt="🔒 Security" height="52">
- 🛡️ **Company isolation**: the API only returns data for companies the user belongs to and modules that are enabled
- 🔑 Passwords are stored with `password_hash`; login tokens are stored hashed and expire
- 🧱 All SQL uses prepared statements

---

<img src="assets/headings/en-09.svg" alt="🛠️ Tech Stack" height="76">

| Layer | Technology |
|---|---|
| 🎨 Frontend | React 19, Vite, Lucide icons |
| 🗄️ Database | MySQL / MariaDB (XAMPP) |
| ⚙️ Backend API | PHP 8 (`backend-php/index.php`) |
| 💾 Demo mode | Browser `localStorage` |

---

<img src="assets/headings/en-10.svg" alt="🚀 Run Locally" height="76">

```powershell
npm install
npm run dev
```

Open 👉 http://localhost:5174/

---

<img src="assets/headings/en-11.svg" alt="🔌 Connect PHP + MySQL" height="76">

**Requirements:** [XAMPP](https://www.apachefriends.org/) (PHP 8 + MySQL) and Node.js.

1. ▶️ Open the **XAMPP Control Panel** and start **MySQL**.
2. 🗄️ Create the database and tables:
   ```powershell
   C:\xampp\php\php.exe backend-php\install.php
   ```
3. 👑 (Optional) Create a Super Admin account:
   ```powershell
   C:\xampp\php\php.exe backend-php\install.php admin you@example.com "YourStrongPassword" "Your Name"
   ```
4. ⚙️ Copy `.env.example` to `.env.local` (it contains `VITE_API_URL=/api`). If your MySQL user or password is not the XAMPP default, copy `backend-php/.env.example` to `backend-php/.env` and edit it.
5. 🚀 Start the PHP API and the website in two terminals:
   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000 backend-php\index.php
   ```
   ```powershell
   npm run dev
   ```
6. 🌐 Open http://localhost:5174/, create an account, sign in and create your first company.

---

<img src="assets/headings/en-12.svg" alt="💾 Demo Mode" height="76">

When `VITE_API_URL` is not set, demo data is saved in this browser's `localStorage`. It is not shared between users or devices, and it is **not** a security boundary. Clear it from your browser's site-data settings.

---

<img src="assets/headings/en-13.svg" alt="🚧 Roadmap" height="76">

- [x] 🔐 PHP login and registration
- [x] 🏢 Companies, module access and platform settings
- [x] 🛒 Atomic sales with stock deduction
- [x] 💾 MySQL storage for products, contacts, sales, purchases, expenses, tasks, employees and branches
- [ ] 📄 Document upload screen
- [ ] 💳 Billing and payment processing
- [ ] ✉️ Employee invitations and full permissions UI
- [ ] 📒 Full accounting ledger and reports

---

<div align="center">

👷 Built by **Saciid Mire** · [**@smire2575-hash**](https://github.com/smire2575-hash)

[🇬🇧 English](README.md) · [🇸🇴 Soomaali](README.so.md) · [🇸🇦 العربية](README.ar.md)

</div>
