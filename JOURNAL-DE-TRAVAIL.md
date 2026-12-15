# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19/A|
| Date du TD | 15 Decembre 2026|
| Dépôt Git (URL) | https://github.com/Kanteerix/s3_FLIGHT-ecommerce_git.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | f8a342c |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/Kanteerix/s3_FLIGHT-ecommerce_git.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAKOTONDRASOA | Anjaranirina Kanto Princia | ETU004662 | rakokanto007@gmail.com | Kanto RAKOTONDRASOA(rakokanto007@gmail.com) |
| 2 | RABEMANANJARA | Fifaliana Fanjaniaina| ETU004672 | fifaliana.rf2@gmail.com | fifa-rabemananjara(fifaliana.rf2@gmail.com)|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Fifaliana RABEMANANJARA | Kanto RAKOTONDRASOA pour le FlightPHP et chemins | `en cours` | - |
| 1 | Table `categorie`, menu issu de la base | Princia RAKOTONDRASOA | Sujet | `en cours` | - |
| 2 | Table `produit`, liste des produits d'une catégorie | | | | |
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
| 15/12/2026 | 15:50 | 15:59 | Kanto RAKOTONDRASOA | 1 | la fonction liste_categories() | categorie.php, routes.php, config.php, schema.sql | la fonction liste_categories() | partiel |
| 15/12/2026| 15:00 | 15:43 | Fifaliana RABEMANANJARA | 0 | Structure | repertoire cree: public, app, data, sql | structure | OK |
| 15/12/2026 | 15:50 | 16:20 | Fifaliana RABEMANANJARA | 0 | Mettre les headers, footer et home dans des fichiers separes| views : fiche.php, home.php, layout.php | header et footer et home NOT OK | bloque |
| 15/12/2026 | 16:10 | 16:32 | Kanto RAKOTONDRASOA | 0 | routeur| routeurs.php| ... | OK |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :**
- **Auteur :** Prénom NOM
- **Outil et modèle :** (exemple : Claude Sonnet, ChatGPT, GitHub Copilot)
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
(coller ici le prompt complet)
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> ...

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant


### Prompt n° 1

- **Date et heure :** 16:29
- **Auteur :** Kanto RAKOTONDRASOA
- **Outil et modèle :** Gemini
- **Étape concernée :** routeur
- **Objectif visé :** Comprendre le routeur

**Prompt envoyé :**

```text
// dans une route
Flight::render('partials/header', ['categories' => $cats], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render('home', [], 'contenu');
Flight::render('layout', ['titre' => 'Accueil']);

Ou est-ce que je mets ca?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Le placer das un fichier routeurs.php dans $router->get('/', function () {})
.

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant


### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Kanto RAKOTONDRASOA | 10 | 70 | 2.1, 3|
| fifa-rabemananjara | 3 | 30 | 2.2, 2.3|

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | dans le template, les chemins sont relatifs (assets/css/...). Sur une URL comme /produit/3, le navigateur cherche /produit/assets/css/..., qui n'existe pas. | dans le template, les chemins sont relatifs (assets/css/...). Sur une URL comme /produit/3, le navigateur cherche /produit/assets/css/..., qui n'existe pas.  | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Pour que la requete sql soit protegee par les fautes de syntaxe. ex : guillemets| Pour eviter les injections sql et les attaques Xhr|
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | config.php, routeurs.php parce que je ne comprends pas bien | tous les cotes FLIGHT|

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | partiel | • Écrire la fonction page() et vérifier que http://localhost:8000/ s'affiche avec le style
complet.|
| 1 | partiel | • Appeler cette fonction dans la fonction page() pour que le header reçoive toujours $categories. • Dans partials/header.php, générer les <li> du menu avec une boucle foreach. Chaque lien pointe vers /categorie/@id. Vérification : ajouter une 4e catégorie directement dans la base, puis recharger la page. Elle apparaît dans le menu sans modifier le code.|
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [X] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [X] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [X] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [X] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [X] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

