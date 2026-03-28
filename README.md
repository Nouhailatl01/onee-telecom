<div align="center">

<img src="https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white"/>
<img src="https://img.shields.io/badge/Status-Production Ready-22c55e?style=for-the-badge"/>

<br/><br/>

# 📡 ONEE Télécom — Système de Gestion d'Infrastructure

> Application web de gestion centralisée des équipements de télécommunication  
> développée lors d'un stage à l'**Office National de l'Électricité et de l'Eau Potable** — Oujda, 2025.

<br/>

[🚀 Démo](#interfaces) · [📦 Installation](#installation) · [🗄️ Base de données](#base-de-données) · [📄 Rapport de stage](./rapport_stage.pdf)

</div>

---

## 🎯 Contexte & Problématique

Le Service Maintenance de la Direction de Transport Orientale (ONEE-Oujda) gérait ses équipements télécom **manuellement**, sans outil centralisé. Cela engendrait des erreurs, des pertes d'information et un manque de traçabilité.

**Solution développée :** une application web complète permettant de centraliser l'inventaire, le suivi et la supervision de l'ensemble des équipements télécom de la région orientale.

---

## ✨ Fonctionnalités

| Module | Description |
|---|---|
| 🏢 **Postes** | CRUD complet — gestion des postes électriques (Oujda, Berkane, Selouane…) |
| ⚙️ **Équipements** | Inventaire détaillé avec photo, version, marque et observations |
| 📶 **Supports HF** | Gestion des liaisons haute fréquence et de leurs composants (CB, CC, BC) |
| 🔗 **CPL** | Suivi des liaisons Courant Porteur en Ligne entre postes |
| 📊 **Dashboard** | Vue d'ensemble avec statistiques graphiques en temps réel |
| 🔐 **Authentification** | Système de login sécurisé avec gestion des rôles (Admin / Utilisateur) |

---

## 🛠️ Stack Technique

```
Backend   →  PHP 7.4+  |  MySQLi  |  WAMP64
Frontend  →  Bootstrap 5.3  |  Chart.js 3.7  |  HTML5 / CSS3 / JavaScript
Base de données  →  MySQL 8.0+  |  phpMyAdmin
```

---

## 🗄️ Base de données

La base `onee_telecom` contient **6 tables** interconnectées :

```
onee_telecom/
├── poste           — Postes électriques de la région
├── supphf          — Supports HF et leurs attributs techniques
├── cpl             — Liaisons CPL (voie, canal, état…)
├── equipements     — Inventaire des équipements
├── maintenances    — Historique des interventions
└── users           — Comptes utilisateurs et rôles
```

> Toutes les relations sont protégées par des **clés étrangères** avec `ON DELETE RESTRICT` pour garantir l'intégrité des données.

---

## 🔒 Sécurité

- ✅ **Prepared Statements** — protection contre les injections SQL
- ✅ **`htmlspecialchars()`** — protection contre les attaques XSS
- ✅ **Validation serveur** — contrôle exhaustif des données en entrée
- ✅ **Gestion des rôles** — accès différenciés Admin / Utilisateur
- ✅ **Logging centralisé** — traçabilité des erreurs et actions critiques

---

## 🚀 Installation

### Prérequis
- WAMP / XAMPP installé et actif
- PHP 7.4+, MySQL 8.0+

### Étapes

```bash
# 1. Cloner le dépôt dans le dossier www de WAMP
git clone https://github.com/votre-username/onee-telecom.git
cd C:/wamp64/www/onee_site

# 2. Importer la base de données
# → Ouvrir phpMyAdmin → Créer la base onee_telecom → Importer onee_telecom.sql

# 3. Configurer la connexion (db_config.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'onee_telecom');
define('DB_USER', 'root');
define('DB_PASS', '');

# 4. Accéder à l'application
http://localhost/onee_site
```

---

## 📐 Architecture & Conception

La conception suit la méthodologie **MERISE** (MCD → MLD) et la modélisation **UML** :

- **Diagramme de cas d'utilisation** — acteurs : Administrateur, Utilisateur
- **Diagrammes de séquence** — authentification, ajout de poste, gestion des équipements
- **Diagramme de classes** — entités : Admin, Poste, Equipement, Support_HF, CPL

---

## 📸 Interfaces

### 🔐 Login
![Login Page](./screenshots/login.png)
*Authentification sécurisée avec logo ONEE*

### 📊 Dashboard
![Dashboard](./screenshots/dashboard.png)
*KPIs en temps réel — postes actifs, CPL connectés, alertes*

### 🏢 Gestion des postes
![Postes CRUD](./screenshots/postes.png)
*Tableau paginé avec filtres et actions CRUD*

### ✏️ Ajout / modification
![Add Form](./screenshots/add-poste.png)
*Formulaires validés côté client et serveur*

### 🗄️ Base de données
![PhpMyAdmin](./screenshots/phpmyadmin.png)
*Console phpMyAdmin — 213 entrées, 6 tables*

---

## 📁 Structure du projet

```
onee_site/
├── index.php              — Point d'entrée / login
├── dashboard.php          — Tableau de bord
├── postes/                — Module gestion des postes
├── equipements/           — Module équipements
├── supphf/                — Module supports HF
├── cpl/                   — Module CPL
├── auth/                  — Authentification & sessions
├── includes/              — Connexion DB, fonctions utilitaires
├── assets/                — CSS, JS, images
└── onee_telecom.sql       — Script d'initialisation de la base
```

---

## 📚 Apprentissages clés

Ce projet m'a permis de mettre en pratique de bout en bout :

- La **conception de base de données relationnelle** (MERISE, normalisation)
- Le **développement web full-stack** en PHP/MySQL sans framework
- L'intégration de **bonnes pratiques de sécurité** (injections SQL, XSS)
- La **modélisation UML** appliquée à un projet réel en milieu industriel
- La **gestion de projet** en contexte professionnel (ONEE, encadrement technique)

---

## 👩‍💻 Auteure

**Nouhaila Touil** — Étudiante ingénieure, ENSA Oujda  
Département Systèmes Électroniques, Informatiques et Réseaux (GSEIR)  
Stage d'initiation — Section Télécom, ONEE-BE Oujda — 2025

---

<div align="center">

*Développé avec ❤️ dans le cadre d'un stage à l'ONEE — Oujda, 2025*

</div>
