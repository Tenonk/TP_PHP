# TP1 : PHP/MySQL - Application de Gestion d'Étudiants

## 📋 Description

Cette application PHP/MySQL permet de gérer une base de données d'étudiants et de filières. Elle inclut :
- Création et gestion de filières
- Ajout, modification, suppression et consultation d'étudiants
- Upload de photos d'étudiants
- Affichage d'une liste complète des étudiants

## 🛠️ Installation

### Prérequis
- Serveur web (Apache, Nginx, etc.)
- PHP 7.0 ou supérieur
- MySQL 5.7 ou supérieur
- phpMyAdmin (optionnel mais recommandé)

### Étapes d'installation

1. **Créer la base de données**
   - Ouvrez phpMyAdmin
   - Importez le fichier `base_de_donnees.sql`
   - Ou exécutez les commandes SQL manuellement

2. **Configuration**
   - Modifiez le fichier `config.php` avec vos paramètres de connexion :
     - `$serveur` : adresse du serveur MySQL
     - `$utilisateur` : nom d'utilisateur MySQL
     - `$motdepasse` : mot de passe MySQL
     - `$base_donnees` : nom de la base de données

3. **Permissions**
   - Assurez-vous que le dossier `uploads/` a les permissions d'écriture (755 ou 777)

4. **Accès**
   - Accédez à l'application via : `http://localhost/esatic_tp/liste_etudiant.php`

## 📁 Structure des fichiers

```
esatic_tp/
├── config.php                 # Configuration de la base de données
├── base_de_donnees.sql       # Script SQL pour créer les tables
├── ajout_filiere.php         # Ajouter une filière
├── ajout_etudiant.php        # Ajouter un étudiant
├── liste_etudiant.php        # Liste des étudiants
├── details_etudiant.php      # Détails d'un étudiant + upload photo
├── modifier_etudiant.php     # Modifier un étudiant
├── supprimer_etudiant.php    # Supprimer un étudiant
├── uploads/                  # Dossier pour les photos (créé automatiquement)
└── README.md                 # Ce fichier
```

## 🔑 Fonctionnalités

### 1. Ajouter une Filière
- Page : `ajout_filiere.php`
- Validation des champs non vides
- Vérification de l'existence de la filière
- Protection contre les doublons

### 2. Ajouter un Étudiant
- Page : `ajout_etudiant.php`
- Validation des champs obligatoires
- Vérification que l'email n'existe pas déjà
- Protection contre l'injection SQL (prepared statements)
- Messages de succès/erreur

### 3. Liste des Étudiants
- Page : `liste_etudiant.php`
- Affichage de tous les étudiants dans un tableau
- Liens vers : détails, modification, suppression
- Lien pour ajouter un nouvel étudiant

### 4. Détails d'un Étudiant
- Page : `details_etudiant.php?id_etudiant=ID`
- Affichage de toutes les informations
- Upload de photo
- Gestion des fichiers image

### 5. Modifier un Étudiant
- Page : `modifier_etudiant.php?id_etudiant=ID`
- Formulaire pré-rempli avec les données actuelles
- Validation des champs
- Vérification de l'email (pas de doublon)

### 6. Supprimer un Étudiant
- Page : `supprimer_etudiant.php?id_etudiant=ID`
- Suppression en base de données
- Suppression de la photo associée

## 🔐 Sécurité

- **Prepared Statements** : Prévention contre l'injection SQL
- **htmlspecialchars()** : Échappement des caractères spéciaux
- **Validation des fichiers** : Vérification du type de fichier pour les uploads
- **Vérifications des paramètres GET** : Redirection si l'ID n'existe pas

## 💾 Base de Données

### Table `filieres`
- id (INT, clé primaire)
- nom_filiere (VARCHAR)
- description_filiere (VARCHAR)
- created_at (DATETIME)
- updated_at (DATETIME)

### Table `etudiants`
- id (INT, clé primaire)
- nom (VARCHAR)
- prenoms (VARCHAR)
- sexe (ENUM M/F)
- email (VARCHAR, UNIQUE)
- contact (VARCHAR)
- quartier (VARCHAR)
- presentation (LONGTEXT)
- photo (VARCHAR)
- id_filiere (INT, clé étrangère)
- created_at (DATETIME)
- updated_at (DATETIME)

## 🎨 Interface

L'application utilise CSS moderne avec :
- Design responsive
- Tableaux élégants
- Formulaires intuitifs
- Notifications de succès/erreur claires
- Icônes pour les actions

## 📝 Notes

- Les photos sont sauvegardées dans le dossier `uploads/`
- Le nom du fichier est généré dynamiquement : `photo_ID_TIMESTAMP.extension`
- Les formats acceptés : jpg, jpeg, png, gif
- Confirmation avant suppression d'un étudiant

## 🐛 Débogage

Si vous rencontrez des problèmes :
1. Vérifiez la connexion à la base de données dans `config.php`
2. Vérifiez les permissions du dossier `uploads/`
3. Vérifiez que la base de données a été créée correctement
4. Activez l'affichage des erreurs PHP si nécessaire

## 📧 Support

Pour toute question ou problème, consultez les fichiers de code qui contiennent des commentaires détaillés.
