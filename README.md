# 🚀 Challenge Technique - Développeur Full Stack

Ce repository contient la solution complète du challenge technique avec **10 tickets résolus (100%)**.

## 📊 Résumé des corrections

**Total : 10 tickets résolus - 85 points**

### 🐛 Bugs fonctionnels (4 tickets - 30 pts)
- ✅ [BUG-001] La recherche ne fonctionne pas avec les accents (8 pts)
- ✅ [BUG-002] Impossible de supprimer le dernier commentaire (7 pts)
- ✅ [BUG-003] Upload d'image > 2MB fait crasher l'application (8 pts)
- ✅ [BUG-004] Les dates s'affichent en anglais et timezone US (7 pts)

### 🔒 Sécurité (3 tickets - 30 pts)
- ✅ [SEC-001] Les mots de passe sont stockés en clair (12 pts)
- ✅ [SEC-002] Injection SQL possible dans la recherche (10 pts)
- ✅ [SEC-003] CORS ouvert + XSS dans les commentaires (8 pts)

### ⚡ Performance (3 tickets - 25 pts)
- ✅ [PERF-001] Problème N+1 queries (9 pts)
- ✅ [PERF-002] Images non optimisées (8 pts)
- ✅ [PERF-003] Aucun système de cache pour l'API (8 pts)

## 🛠️ Technologies utilisées

- **Backend** : PHP 7.4, Laravel 10
- **Frontend** : React 18, Vite
- **Base de données** : MySQL 8
- **Infrastructure** : Docker, Docker Compose

## 📦 Installation

### Prérequis

- Docker Desktop installé
- Git
- 8GB RAM minimum

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone https://github.com/VOTRE-USERNAME/stages-fullstack-challenge.git
cd stages-fullstack-challenge/project
```

2. **Lancer Docker**
```bash
docker-compose up -d
```

3. **Attendre que les conteneurs démarrent** (30-60 secondes)
```bash
docker ps
```

4. **Installer les dépendances backend**
```bash
docker exec -it blog_backend composer install
```

5. **Configurer Laravel**
```bash
docker exec -it blog_backend cp .env.example .env
docker exec -it blog_backend php artisan key:generate
```

6. **Exécuter les migrations et seeders**
```bash
docker exec -it blog_backend php artisan migrate:fresh --seed
```

7. **Installer les dépendances frontend** (si nécessaire)
```bash
docker exec -it blog_frontend npm install
```

## 🌐 Accès à l'application

- **Frontend** : http://localhost:3000
- **Backend API** : http://localhost:8000/api
- **MySQL** : localhost:3306

## 📋 Commandes utiles

### Backend

```bash
# Accéder au conteneur backend
docker exec -it blog_backend bash

# Exécuter les migrations
docker exec -it blog_backend php artisan migrate

# Voir les logs
docker logs blog_backend -f
```

### Frontend

```bash
# Accéder au conteneur frontend
docker exec -it blog_frontend sh

# Voir les logs
docker logs blog_frontend -f
```

### Database

```bash
# Accéder à MySQL
docker exec -it blog_mysql mysql -u blog_user -p
# Password: blog_password
```

## 🔄 Redémarrer / Arrêter

```bash
# Arrêter tous les conteneurs
docker-compose down

# Arrêter et supprimer les volumes (⚠️ supprime la base de données)
docker-compose down -v

# Redémarrer les conteneurs
docker-compose restart

# Reconstruire les conteneurs (après modification des Dockerfiles)
docker-compose up -d --build
```

## 📁 Structure du projet

```
/project/
├── docker-compose.yml          # Orchestration Docker
├── backend/                    # API Laravel
│   ├── app/
│   │   ├── Http/Controllers/  # Contrôleurs API
│   │   ├── Models/            # Modèles Eloquent
│   │   └── ...
│   ├── database/
│   │   ├── migrations/        # Migrations de base de données
│   │   └── seeders/           # Données de test
│   └── routes/api.php         # Routes API
├── frontend/                   # Application React
│   ├── src/
│   │   ├── components/        # Composants React
│   │   ├── services/          # Appels API
│   │   └── App.jsx
│   └── package.json
└── README.md                   # Ce fichier
```

## 📝 Documentation des corrections

Toutes les corrections sont documentées dans le dossier `PR_DOCUMENTATION/` avec :
- Description du problème
- Solution implémentée
- Tests effectués
- Réponses aux questions du challenge

## ✅ Tests des corrections

### BUG-001 : Recherche avec accents
- Rechercher "cafe" trouve "café"
- Rechercher "été" fonctionne

### BUG-002 : Suppression dernier commentaire
- Supprimer le dernier commentaire d'un article → fonctionne sans erreur

### BUG-003 : Upload images
- Uploader une image de 5MB → fonctionne

### BUG-004 : Dates/timezone
- Les dates s'affichent en français avec timezone Europe/Paris

### SEC-001 : Mots de passe hashés
- Les nouveaux mots de passe sont hashés avec bcrypt
- Les mots de passe existants sont auto-migrés lors du login

### SEC-002 : Injection SQL
- Test d'injection SQL : `' OR '1'='1` → ne fonctionne plus

### SEC-003 : CORS + XSS
- CORS limité aux domaines autorisés
- XSS dans les commentaires : scripts ne s'exécutent plus

### PERF-001 : N+1 queries
- Activer le mode performance test → temps de chargement < 200ms
- Vérifier les logs : seulement 3 requêtes SQL au lieu de 101

### PERF-002 : Optimisation images
- Upload d'une image de 4MB → redimensionnée et compressée automatiquement

### PERF-003 : Cache API
- Premier appel à `/api/stats` → requête DB
- Appels suivants (dans les 5 min) → réponse depuis le cache

## 🎯 Pull Requests

Toutes les corrections ont été implémentées dans des branches séparées :
- `BUG-001`, `BUG-002`, `BUG-003`, `BUG-004`
- `SEC-001`, `SEC-002`, `SEC-003`
- `PERF-001`, `PERF-002`, `PERF-003`

Les Pull Requests sont documentées et mergées dans la branche `main`.

## 📞 Support

Pour toute question ou problème :
1. Vérifier les logs Docker : `docker logs blog_backend -f`
2. Vérifier que tous les conteneurs sont en cours d'exécution : `docker ps`
3. Consulter la documentation dans `PR_DOCUMENTATION/`

## 📄 Licence

Ce projet est un challenge technique pour une candidature de stage.

---

**Bon développement !** 🚀
