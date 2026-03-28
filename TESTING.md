# 🧪 Guide de Test - ONEE Télécom

## Checklist de Vérification

### ✅ Authentification
- [ ] Page login charge correctement
- [ ] Connexion avec `admin/password` fonctionne
- [ ] Redirection vers dashboard après login
- [ ] Logout fonctionne et retour à login
- [ ] Session expire après inactivité
- [ ] Impossible d'accéder aux pages sans se connecter

### ✅ Dashboard
- [ ] Affichage des 4 cartes statistiques
- [ ] Statistiques mises à jour en temps réel
- [ ] Pourcentages corrects
- [ ] Tableau activités visible
- [ ] Section alertes visible
- [ ] Responsive sur mobile (< 768px)
- [ ] Responsive sur tablet (768px - 1024px)
- [ ] Responsive sur desktop (> 1024px)

### ✅ Postes (CRUD)
**Create (Ajouter)**
- [ ] Formulaire accessible depuis dashboard
- [ ] Tous les champs visibles
- [ ] Validation: nom obligatoire
- [ ] Validation: type obligatoire
- [ ] Vérification doublon fonctionne
- [ ] Message succès après ajout
- [ ] Poste apparaît dans la liste
- [ ] Redirection automatique vers liste

**Read (Consulter)**
- [ ] Liste des postes s'affiche
- [ ] Pagination fonctionne (10 items max)
- [ ] Toutes les colonnes visibles
- [ ] Données correctes en base

**Update (Modifier)**
- [ ] Bouton Éditer fonctionne
- [ ] Formulaire pré-rempli correctement
- [ ] Modification sauvegardée
- [ ] Message succès affiché
- [ ] Données mises à jour en liste

**Delete (Supprimer)**
- [ ] Bouton Supprimer apparaît
- [ ] Confirmation avant suppression
- [ ] Impossible si utilisé dans CPL
- [ ] Message d'erreur approprié
- [ ] Poste disparaît de la liste après suppression
- [ ] Log error.log complété

### ✅ Supports HF (CRUD)
- [ ] Mêmes vérifications que Postes
- [ ] Vérification doublon sur NomSupport
- [ ] Protection suppression si utilisé en CPL
- [ ] Propriétés numériques validées

### ✅ Équipements (CRUD)
- [ ] Mêmes vérifications que Postes
- [ ] Upload photo fonctionnel
- [ ] Photo s'affiche après upload
- [ ] Types MIME validés
- [ ] Taille fichier limitée

### ✅ CPL (CRUD)
**Create**
- [ ] Postes source/destination disponibles
- [ ] Support HF disponible
- [ ] Fréquences numériques
- [ ] Validations doublons

**Relational Integrity**
- [ ] Impossible de supprimer poste utilisé en CPL
- [ ] Impossible de supprimer support utilisé en CPL
- [ ] Messages d'erreur clairs

### ✅ Sécurité
- [ ] Injection SQL: Essayer `' OR '1'='1` en champ search
  - Résultat attendu: Pas d'erreur SQL, résultat vide
- [ ] XSS: Essayer `<script>alert('xss')</script>` en champ texte
  - Résultat attendu: Texte écrit tel quel, pas d'alerte
- [ ] Accès direct URL sans session
  - Résultat attendu: Redirection vers login
- [ ] Modification URL ID (e.g., edit_poste.php?id=999)
  - Résultat attendu: Message "non trouvé"

### ✅ Performance
- [ ] Dashboard charge en < 2 secondes
- [ ] Liste 100 postes s'affiche rapidement
- [ ] Recherche < 1 seconde
- [ ] Pas de timeout sur opérations standard
- [ ] Base de données réactive

### ✅ Erreurs & Logs
- [ ] error.log se remplit avec les erreurs
- [ ] Messages d'erreur utilisateur clairs
- [ ] Pas d'erreur PHP en console navigateur
- [ ] Logs formatés avec timestamp

### ✅ Base de Données
```sql
-- Vérifier l'intégrité
mysql> USE onee_telecom;

-- Tables présentes
mysql> SHOW TABLES;
-- Résultat: cpl, equipements, poste, supphf, users

-- Contraintes
mysql> SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
       WHERE TABLE_NAME='cpl';
-- Doit montrer les Foreign Keys

-- Index
mysql> SHOW INDEX FROM cpl;
mysql> SHOW INDEX FROM poste;
-- Vérifier présence de tous les index
```

### ✅ Navigation
- [ ] Sidebar fonctionne sur desktop
- [ ] Menu responsive sur mobile
- [ ] Tous les liens fonctionnent
- [ ] Page active surlignée
- [ ] Logout accessible

### ✅ Formulaires
- [ ] Validation côté client
- [ ] Validation côté serveur
- [ ] Messages d'erreur affichés
- [ ] Champs obligatoires marqués
- [ ] Bouton submit fonctionne
- [ ] Bouton annuler retourne à liste

### ✅ Responsive Design
**Mobile (< 480px)**
- [ ] Texte lisible
- [ ] Boutons accessibles
- [ ] Pas de scroll horizontal
- [ ] Menu accessible

**Tablet (480px - 768px)**
- [ ] Layout adapté
- [ ] Colonnes réajustées
- [ ] Navigation ergonomique

**Desktop (> 768px)**
- [ ] Sidebar visible
- [ ] Layout optimal
- [ ] Toutes fonctionnalités visibles

---

## 🧬 Scénarios de Test Complets

### Scénario 1: Ajout Complet
1. Login
2. Aller à Postes
3. Cliquer "Ajouter"
4. Remplir formulaire (Oujda, Central)
5. Valider
6. Vérifier apparition en liste
7. ✅ Succès

### Scénario 2: Modification
1. Aller à Postes
2. Cliquer "Éditer" sur un poste
3. Changer le type (Central → Régional)
4. Valider
5. Vérifier changement en liste
6. ✅ Succès

### Scénario 3: Suppression Protégée
1. Créer un CPL avec Poste A
2. Aller à Postes
3. Cliquer "Supprimer" sur Poste A
4. Message d'erreur: "Utilisé dans des CPL"
5. ✅ Protection fonctionne

### Scénario 4: Doublon
1. Ajouter Poste "Oujda" (déjà existe)
2. Message d'erreur: "Déjà existant"
3. ✅ Validation fonctionne

### Scénario 5: Requête SQL Malveillante
1. Essayer: `Nom = "'; DROP TABLE poste; --"`
2. Aucune suppression ne se produit
3. ✅ Sécurité fonctionne

### Scénario 6: Injection XSS
1. Ajouter Poste avec nom: `<img src=x onerror=alert('xss')>`
2. Pas d'alerte popup
3. Voir le texte échappé dans liste
4. ✅ Sécurité fonctionne

### Scénario 7: Accès Non Autorisé
1. Déconnecter
2. Aller directement à `poste.php`
3. Redirection vers login
4. ✅ Sécurité fonctionne

### Scénario 8: Upload Photo
1. Ajouter équipement avec photo
2. Fichier JPEG/PNG (< 5MB)
3. Photo enregistrée et affichée
4. Essayer PNG et JPEG
5. ✅ Upload fonctionne

### Scénario 9: Pagination
1. Avoir 20+ postes
2. Première page affiche 10 items
3. Cliquer page 2
4. Affiche items 11-20
5. ✅ Pagination fonctionne

### Scénario 10: Dashboard Stats
1. Ajouter 1 Poste
2. Dashboard poste = X+1
3. Pourcentage recalculé
4. ✅ Stats dynamiques

---

## 📊 Métriques de Succès

| Métrique | Cible | Statut |
|----------|-------|--------|
| Temps chargement dashboard | < 2s | ⏳ |
| Temps réponse formulaire | < 1s | ⏳ |
| Erreurs SQL injectées | 0 | ⏳ |
| Erreurs XSS | 0 | ⏳ |
| Doublon acceptés | 0 | ⏳ |
| Suppressions protégées | 100% | ⏳ |
| Tests réussis | 100% | ⏳ |

---

## 🐛 Rapport de Bug

### Template à utiliser:
```
Titre: [Module] Description courte
Sévérité: Critique / Major / Minor
Environnement: Windows / Linux / macOS | Chrome / Firefox / Safari
Étapes:
1. ...
2. ...
3. ...
Résultat attendu: ...
Résultat obtenu: ...
Logs: (error.log si applicable)
```

Exemple:
```
Titre: [Postes] Doublon accepté sur majuscules
Sévérité: Major
Environnement: Windows | Chrome
Étapes:
1. Ajouter poste "Oujda"
2. Ajouter poste "oujda" (minuscules)
3. Les deux sont acceptés
Résultat attendu: Deuxième rejeté
Résultat obtenu: Doublon accepté
Logs: Voir error.log ligne X
```

---

## ✨ Validation Finale

- [ ] Tous les tests réussis
- [ ] Aucun bug critique
- [ ] Documentation complète
- [ ] Code commenté
- [ ] README actualisé
- [ ] INSTALLATION.md actualisé
- [ ] Logs nettoyés
- [ ] Prêt pour production

**Date Validation**: _______________  
**Validateur**: _______________  
**Signature**: _______________

---

**Merci d'avoir testé ONEE Télécom! 🎉**
