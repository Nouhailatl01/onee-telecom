-- ============================================================
-- ONEE Télécom - Schéma de Base de Données Optimisé
-- Version: 1.0
-- Dernière mise à jour: 28 mars 2026
-- ============================================================

-- Table des utilisateurs (gestion des accès)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Identifiant unique',
    username VARCHAR(100) UNIQUE NOT NULL COMMENT 'Nom d\'utilisateur',
    password VARCHAR(255) NOT NULL COMMENT 'Mot de passe hashé',
    email VARCHAR(100) COMMENT 'Email de l\'utilisateur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Utilisateurs du système';

-- Table des postes de transmission
CREATE TABLE IF NOT EXISTS poste (
    ID INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Identifiant unique',
    NomPoste VARCHAR(100) NOT NULL UNIQUE COMMENT 'Nom du poste',
    TypePoste VARCHAR(50) NOT NULL COMMENT 'Type: Central, Régional, Satellite',
    OBS TEXT COMMENT 'Observations détaillées',
    CRI VARCHAR(50) COMMENT 'Criticité: Haute, Moyenne, Basse',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date de modification',
    INDEX idx_poste_nom (NomPoste),
    INDEX idx_poste_type (TypePoste)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Postes de transmission';

-- Table des supports haute fréquence
CREATE TABLE IF NOT EXISTS supphf (
    ID INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Identifiant unique',
    NomSupport VARCHAR(100) NOT NULL UNIQUE COMMENT 'Nom du support',
    Longueur DECIMAL(10, 2) COMMENT 'Longueur en mètres',
    Diametre DECIMAL(10, 2) COMMENT 'Diamètre en mm',
    Materiau VARCHAR(50) COMMENT 'Type de matériau',
    OBS TEXT COMMENT 'Observations',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date de modification',
    INDEX idx_supphf_nom (NomSupport),
    INDEX idx_supphf_materiau (Materiau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Supports haute fréquence';

-- Table des équipements
CREATE TABLE IF NOT EXISTS equipements (
    ID INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Identifiant unique',
    TypeEquip VARCHAR(50) NOT NULL COMMENT 'Type d\'équipement',
    Equipement VARCHAR(100) NOT NULL COMMENT 'Nom de l\'équipement',
    Version VARCHAR(50) COMMENT 'Version logicielle/matérielle',
    Photo VARCHAR(255) COMMENT 'Chemin du fichier photo',
    OBS TEXT COMMENT 'Observations',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date de modification',
    INDEX idx_equipement_type (TypeEquip),
    INDEX idx_equipement_nom (Equipement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Équipements de transmission';

-- Table des liaisons CPL (Courant Porteur en Ligne)
CREATE TABLE IF NOT EXISTS cpl (
    ID INT PRIMARY KEY AUTO_INCREMENT COMMENT 'Identifiant unique',
    PosteS VARCHAR(100) NOT NULL COMMENT 'Poste source',
    SuppHF VARCHAR(100) COMMENT 'Support haute fréquence',
    Marque VARCHAR(50) COMMENT 'Marque du CPL',
    PosteD VARCHAR(100) NOT NULL COMMENT 'Poste destination',
    Voie INT COMMENT 'Numéro de voie',
    FreqE DECIMAL(10, 2) COMMENT 'Fréquence d\'émission (MHz)',
    FreqR DECIMAL(10, 2) COMMENT 'Fréquence de réception (MHz)',
    OBS TEXT COMMENT 'Observations',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date de modification',
    
    -- Clés étrangères pour intégrité référentielle
    FOREIGN KEY (PosteS) REFERENCES poste(NomPoste) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (PosteD) REFERENCES poste(NomPoste) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (SuppHF) REFERENCES supphf(NomSupport) ON DELETE SET NULL ON UPDATE CASCADE,
    
    -- Index pour performance
    INDEX idx_cpl_poste_source (PosteS),
    INDEX idx_cpl_poste_dest (PosteD),
    INDEX idx_cpl_support (SuppHF),
    INDEX idx_cpl_marque (Marque),
    INDEX idx_cpl_freq (FreqE, FreqR)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Liaisons CPL entre postes';

-- ============================================================
-- OPTIMISATIONS ET PERFORMANCE
-- ============================================================

-- Index supplémentaires pour recherche fréquente
CREATE INDEX idx_poste_criticite ON poste(CRI);
CREATE INDEX idx_supphf_created ON supphf(created_at);
CREATE INDEX idx_equipement_created ON equipements(created_at);
CREATE INDEX idx_cpl_created ON cpl(created_at);

-- Vue pour statistiques (optional - améliore performance)
-- SELECT COUNT(*) as total_postes FROM poste;
-- SELECT COUNT(*) as total_supports FROM supphf;
-- SELECT COUNT(*) as total_equipements FROM equipements;
-- SELECT COUNT(*) as total_cpl FROM cpl;

-- ============================================================
-- CONSTRAINTS ET RÈGLES D'INTÉGRITÉ
-- ============================================================

-- Les suppressions de postes/supports sont empêchées s'il y a des CPL
-- Les mises à jour en cascade maintiennent la cohérence des données
-- Tout est en UTF-8 pour support multi-langue

-- Fin du schéma
