# 🚀 Instructions pour pousser vers GitHub

## Votre repository GitHub

**URL** : https://github.com/yasser-moujtahid/stages-fullstack-challenge

## Étape 1 : Créer le repository sur GitHub

### Option A : Forker (Recommandé)

1. Allez sur : https://github.com/voidagency/stages-fullstack-challenge
2. Cliquez sur **"Fork"** (en haut à droite)
3. Choisissez votre compte `yasser-moujtahid`
4. **Rendre le fork privé** :
   - Settings → General → Danger Zone → Change repository visibility → Make private
5. **Ajouter admin@void.fr** :
   - Settings → Collaborators → Add people → `admin@void.fr` (Read)

### Option B : Créer un nouveau repository

1. Allez sur : https://github.com/new
2. **Repository name** : `stages-fullstack-challenge`
3. **Description** : "Challenge technique - Développeur Full Stack - Solution complète"
4. **Visibilité** : Privé (ou Public si le formulaire le demande)
5. **Ne pas initialiser** avec README, .gitignore, ou licence
6. Cliquez sur **"Create repository"**

## Étape 2 : Pousser le code

Le remote est déjà configuré. Exécutez simplement :

```bash
cd stages-fullstack-challenge

# Pousser la branche main
git push -u origin main

# Pousser toutes les autres branches
git push origin --all
```

## Étape 3 : Vérifier

Allez sur : https://github.com/yasser-moujtahid/stages-fullstack-challenge

Vérifiez que :
- ✅ Le README.md est présent
- ✅ Le dossier PR_DOCUMENTATION/ est présent
- ✅ Toutes les branches sont visibles (BUG-001, BUG-002, etc.)
- ✅ Le code est bien présent

## Étape 4 : Créer les Pull Requests (Optionnel)

Pour chaque branche, créez une Pull Request sur GitHub :

1. **Pull requests** → **New pull request**
2. **Base** : `main`
3. **Compare** : `BUG-001` (ou la branche correspondante)
4. **Titre** : `[BUG-001] La recherche ne fonctionne pas avec les accents`
5. **Description** : Copier le contenu de `PR_DOCUMENTATION/BUG-001.md`
6. **Create pull request**
7. **Merge** la PR

Répétez pour toutes les branches.

## URL finale

Une fois tout poussé, votre URL de soumission sera :

```
https://github.com/yasser-moujtahid/stages-fullstack-challenge
```

---

**C'est prêt !** 🚀

