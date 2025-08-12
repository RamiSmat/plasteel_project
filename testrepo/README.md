# Plasteel Tunisie - Système d'Études de Faisabilité

## Vue d'ensemble

Ce système de gestion des demandes d'études de faisabilité pour Plasteel Tunisie permet de gérer le workflow complet des demandes d'injection plastique, de la création à la validation finale.

## Fonctionnalités

### Rôles Utilisateurs

#### 1. Super Administrateur (SUPERADMIN)
- **Création de demandes** : Créer de nouvelles demandes d'études de faisabilité
- **Gestion des utilisateurs** : Créer, modifier, activer/désactiver, supprimer des utilisateurs
- **Gestion des départements** : Créer et gérer les départements de l'entreprise
- **Assignation** : Assigner les demandes aux départements appropriés
- **Validation finale** : Valider les demandes après approbation des départements
- **Impression** : Imprimer les demandes validées
- **Filtrage** : Filtrer les demandes par statut, département, etc.

#### 2. Administrateur (ADMIN)
- **Consultation** : Voir toutes les demandes et utilisateurs (lecture seule)
- **Commentaires** : Ajouter des commentaires sur les demandes
- **Notifications** : Recevoir des notifications sur les nouvelles demandes
- **Aucune modification** : Ne peut pas modifier, supprimer ou valider les demandes

#### 3. Utilisateur (USER)
- **Demandes assignées** : Voir les demandes assignées à leur département
- **Signature** : Signer numériquement les demandes avec canvas
- **Approbation/Refus** : Approuver ou refuser les demandes avec commentaires
- **Commentaires** : Ajouter des commentaires sur les demandes
- **Profil** : Gérer leurs informations personnelles

### Workflow des Demandes

1. **Création** (SUPERADMIN) → Statut: DRAFT
2. **Assignation** (SUPERADMIN) → Statut: ASSIGNED
3. **Révision** (USER) → Statut: IN_REVIEW
4. **Signature** (USER) → Statut: APPROVED/DECLINED
5. **Validation finale** (SUPERADMIN) → Statut: VALIDATED
6. **Impression** (SUPERADMIN) → Statut: PRINTED

## Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd testrepo
   ```

2. **Configurer la base de données**
   - Créer une base de données MySQL nommée `processus_commercial`
   - Importer le schéma : `database_schema.sql`

3. **Configurer l'application**
   - Modifier `config/database.php` avec vos paramètres de connexion
   - Ajuster `BASE_URL` selon votre configuration

4. **Permissions**
   ```bash
   chmod 755 images/signatures/
   ```

5. **Accès à l'application**
   - Ouvrir l'URL configurée dans votre navigateur
   - Utiliser les comptes de démonstration fournis

### Comptes de démonstration

| Rôle | Utilisateur | Mot de passe |
|------|-------------|--------------|
| Super Admin | superadmin | admin123 |
| Admin | admin | admin123 |
| Utilisateur Production | user_production | user123 |
| Utilisateur Qualité | user_qualite | user123 |
| Utilisateur Technique | user_technique | user123 |

## Structure de la base de données

### Tables principales

- **users** : Utilisateurs du système
- **departments** : Départements de l'entreprise
- **requests** : Demandes d'études de faisabilité
- **request_signatures** : Signatures des utilisateurs
- **request_comments** : Commentaires sur les demandes
- **notifications** : Notifications système
- **request_assignees** : Assignations des demandes

### Champs des demandes

- **project_name** : Référence du projet
- **client_name** : Désignation
- **part_number** : Numéro de pièce
- **annual_quantity** : Volume annuel
- **material_type** : Matière première
- **mold_type** : Type de moule
- **machine_tonnage** : Tonnage machine

## Sécurité

- **Authentification** : Sessions sécurisées avec régénération d'ID
- **Autorisation** : Contrôle d'accès basé sur les rôles
- **Validation** : Validation des entrées utilisateur
- **CSRF** : Protection contre les attaques CSRF
- **SQL Injection** : Requêtes préparées avec PDO
- **Mots de passe** : Hachage bcrypt

## Fonctionnalités techniques

### Signature numérique
- Canvas HTML5 pour la signature
- Sauvegarde en PNG
- Validation côté client et serveur

### Notifications
- Notifications en temps réel
- Badges de notification
- Historique des notifications

### Interface utilisateur
- Bootstrap 5 pour le design
- Interface responsive
- Icônes Bootstrap
- Modales pour les actions

## Développement

### Structure des fichiers

```
├── config/          # Configuration
├── includes/        # Fonctions et sessions
├── templates/       # Templates d'interface
├── superadmin/      # Fonctionnalités super admin
├── admin/          # Fonctionnalités admin
├── user/           # Fonctionnalités utilisateur
├── css/            # Styles
├── js/             # JavaScript
├── images/         # Images et signatures
└── database_schema.sql
```

### Ajout de nouvelles fonctionnalités

1. **Nouveau rôle** : Modifier les fonctions de vérification dans `includes/functions.php`
2. **Nouveau statut** : Ajouter dans l'enum de la base de données et les fonctions helper
3. **Nouvelle table** : Créer la migration SQL et les fonctions correspondantes

## Support

Pour toute question ou problème :
- Vérifier les logs d'erreur PHP
- Contrôler les permissions de fichiers
- Valider la configuration de la base de données

## Licence

Ce projet est développé pour Plasteel Tunisie. Tous droits réservés. 