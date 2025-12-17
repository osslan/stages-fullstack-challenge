## [PERF-001] La page liste des articles est très lente (problème N+1)

**Statut** : ✅ Résolu

---

### Problème identifié

Le chargement de la liste des articles souffre d'un **problème N+1** classique : pour chaque article, des requêtes séparées sont exécutées pour charger l'auteur et les commentaires.

**Analyse technique** :
- 1 requête pour charger tous les articles : `SELECT * FROM articles`
- N requêtes pour charger les auteurs : `SELECT * FROM users WHERE id=1`, `SELECT * FROM users WHERE id=2`, etc.
- N requêtes pour charger les commentaires : `SELECT * FROM comments WHERE article_id=1`, etc.

**Total : ~101 requêtes SQL** pour afficher 50 articles au lieu de seulement 3 requêtes.

**Impact** :
- Temps de chargement : ~1500ms (au lieu de ~100ms)
- Surcharge du serveur MySQL
- Ne scale pas (avec 500 articles → 1001 requêtes!)

---

### Solution implémentée

Utilisation de **eager loading** avec `with(['author', 'comments'])` pour charger toutes les relations en une seule fois.

**Fichiers modifiés** :
- `app/Http/Controllers/ArticleController.php`

**Code clé** :
```php
// Avant (N+1 queries)
$articles = Article::all();
// Puis pour chaque article : $article->author et $article->comments
// → 1 + N + N requêtes

// Après (3 queries seulement)
$articles = Article::with(['author', 'comments'])->get();
// → 1 requête pour articles, 1 pour auteurs, 1 pour commentaires
```

**Résultat** :
- **Avant** : ~101 requêtes SQL pour 50 articles
- **Après** : 3 requêtes SQL pour 50 articles (ou 500 articles)
- **Gain** : Réduction de 97% du nombre de requêtes

---

### Tests effectués

- [x] Activation du mode performance test → temps de chargement < 200ms (au lieu de ~1500ms)
- [x] Vérification des logs SQL : seulement 3 requêtes au lieu de 101
- [x] Test avec 50 articles : fonctionne correctement
- [x] Vérification que les données affichées sont correctes (auteurs, commentaires)

---

### Réponses aux questions à considérer

**Q1** : Comment as-tu détecté et mesuré le problème N+1 ? (logs Docker, DevTools Network, autre outil ?)
> J'ai utilisé les logs Docker (`docker logs blog_backend -f`) pour observer les requêtes SQL. J'ai également activé le mode performance test dans l'interface qui simule le coût réel avec un délai de 30ms par article.

**Q2** : Quelle est la différence entre eager loading et lazy loading dans Laravel/Eloquent ?
> **Lazy loading** : Les relations sont chargées à la demande, une requête par relation par article (N+1). **Eager loading** : Toutes les relations sont chargées en une seule requête supplémentaire avec `with()`, réduisant drastiquement le nombre de requêtes.

**Q3** : Comment vérifier que ta solution a effectivement réduit le nombre de requêtes SQL (de 101 à 3) ?
> J'ai comparé les logs SQL avant et après. Avant : ~101 requêtes (`SELECT articles`, puis 50×`SELECT users`, puis 50×`SELECT comments`). Après : 3 requêtes (`SELECT articles`, `SELECT users WHERE id IN (...)`, `SELECT comments WHERE article_id IN (...)`).

**Q4** : Y a-t-il d'autres endroits dans le code avec le même problème ?
> J'ai vérifié le codebase et constaté que `ArticleController::show()` utilise déjà `with(['author', 'comments.user'])`, donc pas de problème là. `StatsController` utilise aussi `with('author')` correctement.

**Q5** : Pourquoi le mode test ajoute-t-il 30ms par article et comment cela simule-t-il une DB distante ?
> En production avec une base de données distante, chaque requête SQL a une latence réseau (10-50ms). Avec 100 requêtes × 30ms = 3 secondes de latence. Le mode test simule cette latence pour rendre le problème N+1 visible même en local.

---

### Temps passé

Environ 1 heure

---

### Difficultés rencontrées

Aucune difficulté. Eager loading est une fonctionnalité standard d'Eloquent.

---

### Checklist

- [x] Code fonctionne localement
- [x] Tests manuels passés
- [x] Commits avec messages clairs
- [x] Documentation mise à jour si nécessaire

