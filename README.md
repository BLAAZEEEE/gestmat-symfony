# GestMat – prêt de matériel

Application Symfony qui recense le matériel prêté par le lycée (ordinateurs, vidéoprojecteurs, caméras, kits Arduino) et enregistre les prêts et les retours.

## Installation

Copier d'abord le fichier d'environnement :

```bash
cp .env.example .env
```

Dans `.env`, remplir au minimum :

```
APP_ENV=dev
APP_SECRET=une_chaine_au_hasard
APP_SHARE_DIR=var/share
DATABASE_URL="sqlite:///%kernel.project_dir%/var/gestmat.db"
MESSENGER_TRANSPORT_DSN=doctrine://default?auto_setup=0
MAILER_DSN=null://null
DEFAULT_URI=http://localhost
```

Puis installer les dépendances, créer la base et charger les données de test :

```bash
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
php -S localhost:8000 -t public
```

L'application est sur http://localhost:8000.

## Comptes de test

Mot de passe pour tous : `motdepasse`

| Compte | Rôle | Droits |
|---|---|---|
| admin@gestmat.fr | ROLE_ADMIN | Tout, y compris la gestion des catégories |
| gestion@gestmat.fr | ROLE_GESTIONNAIRE | Ajouter, modifier et supprimer du matériel ; gérer les prêts |
| eleve@gestmat.fr | aucun | Consulter le catalogue et ses propres prêts |
| eleve2@gestmat.fr | aucun | Idem |

## Pages

| URL | Page | Accès |
|---|---|---|
| `/` | Accueil : nombre de matériels et de prêts en cours | Public |
| `/materiels` | Catalogue, avec recherche `?q=` | Public |
| `/materiels/{id}` | Détail d'un matériel (et historique des prêts pour les gestionnaires) | Public |
| `/materiels/categorie/{id}` | Matériels d'une catégorie | Public |
| `/materiels/nouveau`, `/materiels/{id}/modifier` | Ajout et modification | Gestionnaire |
| `/prets/nouveau/{id}` | Prêter un matériel | Gestionnaire |
| `/prets/retards` | Prêts en retard | Gestionnaire |
| `/prets` | Mes prêts | Connecté |
| `/categorie` | Gestion des catégories | Administrateur |
| `/login`, `/logout` | Connexion et déconnexion | Public |
