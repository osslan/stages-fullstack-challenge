# 🚀 Guide de création du repository GitHub

## Étape 1 : Créer le repository sur GitHub

### Option A : Forker le repository original (Recommandé)

1. **Aller sur** : https://github.com/voidagency/stages-fullstack-challenge
2. **Cliquer sur "Fork"** (bouton en haut à droite)
3. **Choisir votre compte** comme destination
4. **Rendre le fork privé** :
   - Aller dans **Settings** → **General** → **Danger Zone** → **Change repository visibility**
   - Sélectionner **"Make private"**
5. **Ajouter admin@void.fr comme collaborateur** :
   - **Settings** → **Collaborators** → **Add people**
   - Ajouter `admin@void.fr` avec le rôle **"Read"**

### Option B : Créer un nouveau repository

1. **Aller sur GitHub** : https://github.com/new
2. **Nom du repository** : `stages-fullstack-challenge`
3. **Description** : "Challenge technique - Développeur Full Stack - Solution complète"
4. **Visibilité** : 
   - **Privé** (selon CHALLENGE.md) OU **Public** (si le formulaire le demande)
5. **Ne pas initialiser** avec README, .gitignore, ou licence
6. **Créer le repository**

## Étape 2 : Configurer le remote et pousser le code

### Si vous avez forké (Option A)

```bash
cd stages-fullstack-challenge

# Vérifier le remote actuel
git remote -v

# Le remote devrait déjà pointer vers votre fork
# Si ce n'est pas le cas, changer le remote :
git remote set-url origin https://github.com/VOTRE-USERNAME/stages-fullstack-challenge.git
```

### Si vous avez créé un nouveau repo (Option B)

```bash
cd stages-fullstack-challenge

# Supprimer le remote actuel (qui pointe vers voidagency)
git remote remove origin

# Ajouter votre nouveau repository comme remote
git remote add origin https://github.com/VOTRE-USERNAME/stages-fullstack-challenge.git
```

## Étape 3 : Pousser toutes les branches

```bash
# Pousser la branche main avec toutes les branches
git push -u origin main

# Pousser toutes les autres branches
git push origin BUG-001
git push origin BUG-002
git push origin BUG-003
git push origin BUG-004
git push origin SEC-001
git push origin SEC-002
git push origin SEC-003
git push origin PERF-001
git push origin PERF-002
git push origin PERF-003

# OU pousser toutes les branches en une fois
git push origin --all
```

## Étape 4 : Vérifier sur GitHub

1. **Aller sur votre repository** : https://github.com/VOTRE-USERNAME/stages-fullstack-challenge
2. **Vérifier que** :
   - ✅ Le README.md est présent
   - ✅ Le dossier PR_DOCUMENTATION/ est présent
   - ✅ Toutes les branches sont visibles
   - ✅ Le code est bien présent

## Étape 5 : Créer les Pull Requests (Optionnel mais recommandé)

Pour chaque branche, créer une Pull Request :

1. **Aller sur GitHub** → **Pull requests** → **New pull request**
2. **Base** : `main`
3. **Compare** : `BUG-001` (ou la branche correspondante)
4. **Titre** : `[BUG-001] La recherche ne fonctionne pas avec les accents`
5. **Description** : Copier le contenu de `PR_DOCUMENTATION/BUG-001.md`
6. **Créer la Pull Request**
7. **Merger la PR** (après validation)

Répéter pour toutes les branches.

## URL de votre repository

Une fois tout poussé, votre URL sera :

```
https://github.com/VOTRE-USERNAME/stages-fullstack-challenge
```

**Remplacez `VOTRE-USERNAME` par votre nom d'utilisateur GitHub.**

## ⚠️ Important

- Si le formulaire demande un **dépôt public**, vous pouvez rendre le repository public dans **Settings** → **Change visibility**
- Assurez-vous que le README.md contient les instructions de configuration (✅ déjà fait)
- Toutes les branches doivent être poussées pour que les PRs soient visibles

---

**Bon courage !** 🚀

