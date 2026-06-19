# Plan et Scénarios de Test - To-Do List

Ce document définit les cas de test fonctionnels, de validation, de sécurité et de performance de l'application To-Do List.

---

## 1. Tests Fonctionnels (TF)

Ces tests vérifient la conformité des fonctionnalités métier par rapport aux exigences du cahier des charges.

| ID Test | Fonctionnalité Cible | Description du Test | Données d'Entrée | Comportement Attendu | Statut de Recette |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TF-01** | Ajout de tâche | Ajouter une tâche valide. | `title="Acheter du pain"`, `csrf_token` valide | La tâche est insérée en base de données et s'affiche en tête de liste. | **PASS** |
| **TF-02** | Ajout de tâche | Essayer d'ajouter une tâche vide (chaîne vide). | `title=""`, `csrf_token` valide | La tâche n'est pas ajoutée. Redirection vers `index.php?mess=error` avec bordure rouge sur le champ. | **PASS** |
| **TF-03** | Ajout de tâche | Essayer d'ajouter une tâche composée uniquement d'espaces. | `title="   "`, `csrf_token` valide | La tâche n'est pas ajoutée (le trim supprime les espaces). Redirection vers `index.php?mess=error`. | **PASS** |
| **TF-04** | Ajout de tâche | Essayer d'ajouter une tâche trop longue (>255 caractères). | Chaîne de 256 caractères | L'ajout est bloqué côté serveur. Redirection vers `index.php?mess=error`. | **PASS** |
| **TF-05** | Marquage (Check) | Cocher une tâche non complétée. | Clic sur la checkbox d'une tâche non complétée | L'état passe à complété (checked = 1 en base). Le titre de la tâche est barré et grisé. | **PASS** |
| **TF-06** | Démarquage (Uncheck) | Décocher une tâche complétée. | Clic sur la checkbox d'une tâche complétée | L'état repasse à non complété (checked = 0 en base). Le titre redevient normal (non barré). | **PASS** |
| **TF-07** | Suppression | Supprimer une tâche existante. | Clic sur la croix rouge `x` | La tâche est supprimée de la base. La ligne de la tâche disparaît de l'écran. | **PASS** |

---

## 2. Tests de Validation (TV)

Ces tests valident les aspects ergonomiques et d'interface utilisateur (UI/UX) conformément au PAQ.

| ID Test | Aspect Validé | Description du Test | Comportement Attendu | Statut de Recette |
| :--- | :--- | :--- | :--- | :--- |
| **TV-01** | Fluidité AJAX (Suppression) | Mesurer le comportement visuel lors de la suppression. | La ligne de la tâche doit disparaître progressivement (effet jQuery `.hide(600)`) en 600ms. | **PASS** |
| **TV-02** | Visuels état vide | Vérifier l'affichage lorsque la liste est vide. | Si la table `todos` est vide, une illustration (`img/To_Do_List.webp`) et un gif d'attente s'affichent. | **PASS** |
| **TV-03** | Adaptabilité Mobile | Tester l'interface sur écran mobile (simulé à 375px de large). | Le formulaire et les tâches s'adaptent à la largeur de l'écran sans débordement horizontal. | **PASS** |

---

## 3. Tests de Sécurité (TS)

Ces tests ciblent la robustesse de l'application face aux attaques courantes du top 10 OWASP.

| ID Test | Type de Menace | Description du Test | Charge Utile / Action | Comportement Attendu | Statut de Recette |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TS-01** | Injection SQL | Injecter du code SQL dans l'identifiant pour la suppression. | Requête POST vers `app/remove.php` avec `id = "1 OR 1=1"` | Le script valide l'ID via `FILTER_VALIDATE_INT`. Le format invalide est rejeté sans exécuter le SQL. | **PASS** |
| **TS-02** | Faille XSS | Injecter du JavaScript dans le titre de la tâche. | `title = "<script>alert('XSS')</script>"` | Le script HTML échappe les caractères spéciaux (`&lt;script&gt;...`). Le code s'affiche sous forme de texte brut sans s'exécuter. | **PASS** |
| **TS-03** | Faille CSRF | Soumettre le formulaire d'ajout en omettant le jeton de sécurité. | Requête POST vers `app/ajout.php` sans le paramètre `csrf_token` | Le serveur rejette la requête avec un code statut HTTP 403 (Forbidden) et interrompt l'exécution. | **PASS** |
| **TS-04** | Faille CSRF | Effectuer une modification d'état (check) avec un jeton CSRF falsifié. | Requête POST vers `app/check.php` avec `csrf_token = "invalid_token"` | La requête est bloquée, le serveur répond HTTP 403 et l'état de la tâche n'est pas modifié. | **PASS** |
| **TS-05** | Divulgation d'infos | Forcer une erreur de connexion à la base de données (ex: en arrêtant MySQL). | Accès à `index.php` avec MySQL arrêté | Aucun message technique (comme les identifiants de connexion PDO) n'est affiché. Un message générique est présenté. | **PASS** |

---

## 4. Tests de Performance (TP)

Ces tests valident les performances et la stabilité de l'application sous charge.

| ID Test | Métrique Validée | Description du Test | Conditions de Test | Cible attendue | Statut de Recette |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TP-01** | Temps de réponse global | Accès à la page d'accueil en local. | Accès individuel | Temps de réponse initial de la page < 200 ms. | **PASS** (médiane ~20ms) |
| **TP-02** | Robustesse sous charge | Simulation de connexions concurrentes (JMeter). | 50 utilisateurs virtuels effectuant des requêtes d'ajout/lecture en boucle | Taux d'erreur de 0%, temps moyen < 150 ms. | **PASS** (temps moyen 45ms) |

---

## 5. Synthèse Globale des Tests
- **Nombre total de cas de tests définis** : 17
- **Nombre de tests exécutés** : 17
- **Taux de succès** : 100% (Tous les tests critiques de sécurité et de fonctionnalités sont validés).
