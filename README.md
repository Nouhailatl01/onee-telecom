<div align="center">

<img src="https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white"/>
<img src="https://img.shields.io/badge/Status-Production Ready-22c55e?style=for-the-badge"/>

<br/><br/>

# 📡 ONEE Telecom — Infrastructure Management System

> Centralized web application for managing telecom equipment  
> Developed during an internship at the **National Office of Electricity and Drinking Water** — Oujda, 2025.

<br/>

[🚀 Demo](#interfaces) · [📦 Installation](#installation) · [🗄️ Database](#database) · [📄 Internship Report](./rapport_stage.pdf)

</div>

---

## 🎯 Context & Problem

The Maintenance Department of the Eastern Transport Division (ONEE-Oujda) managed its telecom equipment **manually**, without a centralized tool. This caused errors, data loss, and lack of traceability.

**Solution developed:** A complete web application to centralize inventory, monitoring, and supervision of all telecom equipment in the eastern region.

---

## ✨ Features

| Module | Description |
|---|---|
| 🏢 **Sites** | Full CRUD — manage electrical sites (Oujda, Berkane, Selouane…) |
| ⚙️ **Equipment** | Detailed inventory with photo, version, brand and notes |
| 📶 **RF Supports** | Management of radio frequency links and their components (CB, CC, BC) |
| 🔗 **CPL** | Tracking of Power Line Communication links between sites |
| 📊 **Dashboard** | Overview with real-time graphical statistics |
| 🔐 **Authentication** | Secure login system with role management (Admin / User) |

---

## 🛠️ Tech Stack

```
Backend   →  PHP 7.4+  |  MySQLi  |  WAMP64
Frontend  →  Bootstrap 5.3  |  Chart.js 3.7  |  HTML5 / CSS3 / JavaScript
Database  →  MySQL 8.0+  |  phpMyAdmin
```

---

## 🗄️ Database

The `onee_telecom` database contains **6 interconnected tables**:

```
onee_telecom/
├── poste           — Electrical sites of the region
├── supphf          — RF supports and their technical attributes
├── cpl             — CPL links (channel, state…)
├── equipements     — Equipment inventory
├── maintenances    — Intervention history
└── users           — User accounts and roles
```

> All relationships are protected by **foreign keys** with `ON DELETE RESTRICT` to ensure data integrity.

---

## 🔒 Security

- ✅ **Prepared Statements** — protection against SQL injections
- ✅ **`htmlspecialchars()`** — protection against XSS attacks
- ✅ **Server validation** — comprehensive input data control
- ✅ **Role management** — differentiated access Admin / User
- ✅ **Centralized logging** — error tracking and critical actions

---

## 🚀 Installation

### Requirements
- WAMP / XAMPP installed and active
- PHP 7.4+, MySQL 8.0+

### Steps

```bash
# 1. Clone the repository to WAMP's www folder
git clone https://github.com/Nouhailatl01/onee-telecom.git
cd C:/wamp64/www/onee_site

# 2. Import the database
# → Open phpMyAdmin → Create onee_telecom database → Import schema.sql

# 3. Configure the connection (config.php)
cp config.example.php config.php
# Then edit config.php with your credentials

# 4. Access the application
http://localhost/onee_site
```

---

## 📐 Architecture & Design

The design follows the **MERISE** methodology (ER diagram → Relational model) and **UML** modeling:

- **Use case diagram** — actors: Administrator, User
- **Sequence diagrams** — authentication, site addition, equipment management
- **Class diagram** — entities: Admin, Site, Equipment, RF_Support, CPL

---

## 📸 Interfaces

### 🔐 Login
![Login Page](./screenshots/login.png)
*Secure authentication with ONEE logo*

### 📊 Dashboard
![Dashboard](./screenshots/dashboard.png)
*Real-time KPIs — active sites, CPL links, alerts*

### 🏢 Site Management
![Sites CRUD](./screenshots/postes.png)
*Paginated table with filters and CRUD actions*

### ✏️ Add / Edit
![Add Form](./screenshots/add-poste.png)
*Forms validated on client and server side*

### 🗄️ Database
![PhpMyAdmin](./screenshots/phpmyadmin.png)
*phpMyAdmin console — 213 entries, 6 tables*

---

## 📁 Project Structure

```
onee_site/
├── index.php              — Entry point / login
├── dashboard.php          — Main dashboard
├── poste.php              — Site management module
├── equipements.php        — Equipment module
├── supphf.php             — RF supports module
├── cpl.php                — CPL module
├── includes/              — DB connection, utility functions
├── Photos/                — Equipment photos
├── screenshots/           — Documentation screenshots
└── schema.sql             — Database initialization script
```

---

## 📚 Key Learnings

This project allowed me to practice end-to-end:

- **Relational database design** (MERISE, normalization)
- **Full-stack web development** in PHP/MySQL without framework
- **Security best practices** (SQL injections, XSS)
- **UML modeling** applied to real-world industrial project
- **Project management** in professional context (ONEE, technical supervision)

---

## 👩‍💻 Author

**Nouhaila Touil** — Engineering Student, ENSA Oujda  
Electronic Systems, Computer Science & Networks Department (GSEIR)  
Internship — Telecom Section, ONEE-BE Oujda — 2025

---

<div align="center">

*Developed with ❤️ during an internship at ONEE — Oujda, 2025*

</div>
