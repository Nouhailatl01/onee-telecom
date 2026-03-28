# 🚀 Guide d'Installation Détaillé - ONEE Télécom

## Prérequis Système

### Serveur Web
- **Apache 2.4+** avec `mod_rewrite` activé
- **PHP 7.4+** (recommandé: PHP 8.1+)
- **MySQL 5.7+** ou **MariaDB 10.3+**

### Environnement Local (WAMP/XAMPP)
- WAMP64 version 3.2+
- Apache 2.4.51+
- PHP 7.4.26+
- MySQL 8.0.24+

### Navigateurs Supportés
- Chrome 90+
- Firefox 88+
- Edge 90+
- Safari 14+

---

## 📋 Configuration Préalable

### 1. Vérifier que MySQL est Démarré

**Windows (WAMP)**
```bash
# Ouvrir le contrôle du WAMP
# Clic sur l'icône WAMP → MySQL → Start/Restart
```

**Linux**
```bash
sudo service mysql start
# ou
sudo systemctl start mariadb
```

**macOS**
```bash
mysql.server start
```

### 2. Créer la Base de Données

```bash
# Connexion à MySQL
mysql -u root -p

# Créer la base
CREATE DATABASE onee_telecom;
CREATE USER 'onee_user'@'localhost' IDENTIFIED BY 'onee_password_secure';
GRANT ALL PRIVILEGES ON onee_telecom.* TO 'onee_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Importer le Schéma

```bash
mysql -u root -p onee_telecom < schema.sql

# Vérifier l'import
mysql -u root -p -e "USE onee_telecom; SHOW TABLES;"
```

---

## 📂 Installation du Projet

### Option 1: WAMP64 (Windows)

```bash
# 1. Copier le projet
xcopy C:\Users\nouha\Desktop\onee_site C:\wamp64\www\onee_site /E /I

# 2. Configurer config.php
# Éditer C:\wamp64\www\onee_site\config.php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "onee_telecom";

# 3. Créer le dossier Photos s'il n'existe pas
mkdir C:\wamp64\www\onee_site\Photos

# 4. Définir les permissions
# Dossier Photos: Lecture/Écriture
# Fichier error.log: Lecture/Écriture

# 5. Accéder via navigateur
# http://localhost/onee_site
```

### Option 2: Linux (Apache + MySQL)

```bash
# 1. Cloner le projet
cd /var/www/html
git clone <url-repo> onee_site

# 2. Configurer config.php
sudo nano onee_site/config.php
# Adapter $host, $user, $password

# 3. Permissions
sudo chown -R www-data:www-data onee_site
sudo chmod -R 755 onee_site
sudo chmod -R 775 onee_site/Photos
sudo touch onee_site/error.log
sudo chmod 666 onee_site/error.log

# 4. Redémarrage Apache
sudo systemctl restart apache2

# 5. Accéder via navigateur
# http://localhost/onee_site
```

### Option 3: macOS (Homebrew)

```bash
# 1. Installer les dépendances si nécessaire
brew install php mysql

# 2. Démarrer les services
brew services start php
brew services start mysql

# 3. Copier le projet
cp -r onee_site /Library/WebServer/Documents/

# 4. Configurer config.php
nano /Library/WebServer/Documents/onee_site/config.php

# 5. Permissions
chmod -R 755 /Library/WebServer/Documents/onee_site
chmod -R 775 /Library/WebServer/Documents/onee_site/Photos

# 6. Accéder
# http://localhost/onee_site
```

---

## 🔧 Configuration de config.php

```php
<?php
// ========== BASE DE DONNÉES ==========
$host = "localhost";           // Serveur MySQL
$user = "root";                // Utilisateur MySQL
$password = "";                // Mot de passe (vide par défaut en local)
$dbname = "onee_telecom";      // Nom de la base

// Pour environnement de production:
// $host = "db.production.com";
// $user = "onee_prod";
// $password = "SecurePassword123!";
// $dbname = "onee_telecom_prod";

// ========== CONFIGURATION PHP ==========
date_default_timezone_set('Africa/Casablanca');
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Ne pas afficher en production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Autres configurations possibles:
// ini_set('max_execution_time', '300');    // Timeout scripts
// ini_set('upload_max_filesize', '50M');   // Max upload
// ini_set('post_max_size', '50M');         // Max POST
?>
```

---

## 🔐 Configuration de Sécurité

### 1. Modifier les Identifiants de Connexion

**login.php** (ligne ~20)
```php
$valid_users = [
    'admin' => password_hash('NewPassword123!', PASSWORD_DEFAULT),
    // Ajouter d'autres utilisateurs si nécessaire
];
```

### 2. HTTPS en Production

Configurer SSL/TLS dans Apache:
```apache
<VirtualHost *:443>
    ServerName onee-telecom.com
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/cert.pem
    SSLCertificateKeyFile /etc/ssl/private/key.pem
    DocumentRoot /var/www/html/onee_site
</VirtualHost>
```

### 3. Permissions des Fichiers

```bash
# Production (minimal permissions)
sudo chmod 644 *.php
sudo chmod 644 config.php      # Attention: pas 777!
sudo chmod 755 includes/
sudo chmod 775 Photos/
sudo chmod 644 error.log
```

### 4. Fichier .htaccess

Créer `.htaccess` à la racine:
```apache
# Bloquer l'accès à fichiers sensibles
<FilesMatch "\.(env|sql|log)$">
    Deny from all
</FilesMatch>

# Redirection HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Empêcher le listing de répertoires
Options -Indexes

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/css text/javascript application/javascript
</IfModule>
```

---

## 📝 Initialisation Données

### Données de Test

```bash
# Ajouter des données de test
mysql -u root -p onee_telecom << EOF

-- Postes
INSERT INTO poste (NomPoste, TypePoste, OBS, CRI) VALUES
('Oujda', 'Central', 'Poste principal', 'Haute'),
('Berkane', 'Régional', 'Poste régional', 'Moyenne'),
('Bourdim', 'Satellite', 'Poste satellite', 'Basse');

-- Supports HF
INSERT INTO supphf (NomSupport, Longueur, Diametre, Materiau) VALUES
('Support_001', 50.5, 12.5, 'Acier'),
('Support_002', 75.0, 15.0, 'Aluminium');

-- Équipements
INSERT INTO equipements (TypeEquip, Equipement, Version) VALUES
('Répéteur', 'REP-2000', '2.1'),
('Amplificateur', 'AMP-500', '1.5');

EOF
```

### Ou via Interface Web

1. Aller à `http://localhost/onee_site`
2. Login: `admin` / `password`
3. Utiliser les formulaires pour ajouter les données

---

## ✅ Vérification Post-Installation

### 1. Tester la Connexion DB

```bash
php -r "
include 'config.php';
echo 'Connexion DB: ' . ($conn ? 'OK' : 'ERREUR') . PHP_EOL;
echo 'Charset: ' . $conn->character_set_name() . PHP_EOL;
"
```

### 2. Vérifier les Dossiers

```bash
ls -la /var/www/html/onee_site/

# Doit avoir:
# - Photos/        (dossier avec permissions 775)
# - error.log      (fichier avec permissions 666)
# - includes/      (dossier)
# - *.php files    (fichiers PHP)
```

### 3. Tester l'Application

```
1. Accéder à http://localhost/onee_site
2. Login avec admin/password
3. Consulter le dashboard
4. Tester chaque section: Postes, Supports HF, Équipements, CPL
5. Tester Create, Read, Update, Delete
```

### 4. Vérifier les Logs

```bash
tail -f /var/www/html/onee_site/error.log

# Doit rester vide ou avoir que des infos
```

---

## 🐛 Dépannage

### Erreur: "Connection refused"
```
Cause: MySQL n'est pas démarré
Solution: Démarrer MySQL
  - Windows: WAMP → MySQL → Start
  - Linux: sudo systemctl start mysql
  - macOS: brew services start mysql
```

### Erreur: "Access denied for user"
```
Cause: Mauvais identifiants dans config.php
Solution: 
  1. Vérifier les identifiants MySQL
  2. Réinitialiser le mot de passe si nécessaire
  3. Vérifier les permissions MySQL
```

### Erreur: "Permission denied" sur error.log
```
Cause: Permissions insuffisantes
Solution:
  chmod 666 error.log
  chown www-data:www-data error.log  (Linux)
```

### Photos ne s'affichent pas
```
Cause: Dossier Photos non accessible
Solution:
  1. Vérifier dossier existe: mkdir -p Photos
  2. Vérifier permissions: chmod 775 Photos
  3. Vérifier chemin dans config.php
```

### Session expire trop vite
```
Cause: session.gc_maxlifetime trop bas
Solution:
  Éditer php.ini:
  session.gc_maxlifetime = 3600  # 1 heure
  session.cookie_lifetime = 0     # Session browser
```

---

## 📊 Performance en Production

### Optimisations Recommandées

1. **Cache APC/OpCache**
```php
// php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
```

2. **Compression GZIP**
```php
// config.php ou .htaccess
ini_set('zlib.output_compression', 1);
```

3. **Database**
```sql
-- Vérifier les index
SHOW KEYS FROM poste;
SHOW KEYS FROM cpl;

-- Analyser les tables
ANALYZE TABLE poste;
ANALYZE TABLE supphf;
```

4. **Monitoring**
```bash
# Vérifier espace disque
df -h

# Vérifier mémoire
free -m

# Logs MySQL
tail -f /var/log/mysql/error.log
```

---

## 🔄 Backup & Restauration

### Backup Automatique

```bash
#!/bin/bash
# backup.sh
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/onee_telecom"

mkdir -p $BACKUP_DIR

# Backup DB
mysqldump -u root -p onee_telecom > $BACKUP_DIR/onee_telecom_$DATE.sql

# Backup fichiers
tar -czf $BACKUP_DIR/onee_site_$DATE.tar.gz /var/www/html/onee_site

echo "Backup effectué: $BACKUP_DIR"
```

### Restauration

```bash
# Restaurer la base
mysql -u root -p onee_telecom < backup/onee_telecom_20260328_120000.sql

# Restaurer les fichiers
tar -xzf backup/onee_site_20260328_120000.tar.gz -C /var/www/html/
```

---

## 📞 Support

**Problèmes d'installation?**
1. Vérifier que tous les prérequis sont installés
2. Consulter les logs: `error.log`
3. Vérifier les permissions des fichiers
4. Tester la connexion DB directement

**Pour aide:**
- Documentation: Voir README.md
- Logs d'erreur: error.log
- Vérifier les commentaires dans config.php

---

**Bon déploiement!** 🚀
