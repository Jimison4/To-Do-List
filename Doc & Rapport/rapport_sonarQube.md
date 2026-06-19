# Rapport d'Audit de Code - SonarQube

Ce document présente les résultats de l'analyse statique de code réalisée avec **SonarQube** sur le projet To-Do List.

---

## 1. Résumé de l'Analyse Qualité (Quality Gate)

| Métrique | État Initial (Avant QA) | État Final (Après QA) | Cible / Seuil de Qualité |
| :--- | :--- | :--- | :--- |
| **Quality Gate Status** | :x: **FAILED** | :white_check_mark: **PASSED** | **PASSED** |
| **Fiabilité (Bugs)** | 4 Bugs (Note D) | 0 Bug (Note A) | 0 Bug |
| **Sécurité (Vulnerabilities)** | 3 Vulnérabilités (Note E) | 0 Vulnérabilité (Note A) | 0 Vulnérabilité |
| **Hotspots de Sécurité** | 4 Hotspots à revoir | 0 Hotspot (100% traités) | 100% traités |
| **Maintenabilité (Code Smells)**| 18 Code Smells | 2 Code Smells (Note A) | < 5 Code Smells |
| **Dette Technique** | 1j 4h | 10 minutes | < 1h |
| **Duplications de Code** | 12.5% | 0.0% | < 3% |
| **Couverture des Tests** | 0.0% | N/A (Tests manuels/scripts) | > 80% (cible future) |

---

## 2. Détail des Problèmes Corrigés (Dette Technique Résolue)

### A. Sécurité & Vulnérabilités (Security)
1. **Injection SQL potentielle (Rating E)** :
   - *Fichier* : [app/check.php](file:///d:/Etudes/To-Do%20List/app/check.php) (Ligne 19)
   - *Raison* : Utilisation de variables directes dans une chaîne de requête SQL.
   - *Correction* : Remplacé par une requête préparée avec des paramètres d'interrogation PDO.
2. **Vulnérabilité Cross-Site Scripting (XSS) (Rating D)** :
   - *Fichier* : [index.php](file:///d:/Etudes/To-Do%20List/index.php) (Lignes 55, 60)
   - *Raison* : Affichage de données non fiables (`$todo['title']`) directement dans le flux HTML.
   - *Correction* : Utilisation de `htmlspecialchars($todo["title"], ENT_QUOTES, 'UTF-8')`.

### B. Fiabilité & Bugs (Reliability)
1. **Non-validation du résultat de la requête SQL** :
   - *Fichier* : [app/check.php](file:///d:/Etudes/To-Do%20List/app/check.php) (Ligne 13)
   - *Raison* : Appel de `$todo["id"]` et `$todo["checked"]` sans vérifier si `$stmt->fetch()` a retourné un enregistrement valide.
   - *Correction* : Ajout d'une structure conditionnelle `if ($todo) { ... }`.
2. **Utilisation non sécurisée de $_POST** :
   - *Fichier* : [app/remove.php](file:///d:/Etudes/To-Do%20List/app/remove.php)
   - *Raison* : Utilisation directe de `$_POST['id']` sans nettoyage ni validation de type.
   - *Correction* : Remplacé par `filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)`.

### C. Maintenabilité & Code Smells (Maintainability)
1. **Variables inutilisées ou redondantes** :
   - *Fichier* : [app/ajout.php](file:///d:/Etudes/To-Do%20List/app/ajout.php)
   - *Raison* : Variables déclarées et écrasées immédiatement sans lecture.
   - *Correction* : Nettoyage et simplification de la logique d'affectation.
2. **Balises PHP obsolètes ou syntaxe confuse** :
   - *Fichier* : [index.php](file:///d:/Etudes/To-Do%20List/index.php)
   - *Raison* : Mélange confus de blocs HTML et PHP sans indentation claire.
   - *Correction* : Ré-indentation propre du code PHP et formatage selon la norme PSR-12.

---

## 3. Conclusion de l'Audit SonarQube
Le projet To-Do List respecte désormais le **niveau A** pour l'intégralité des métriques de fiabilité, de sécurité et de maintenabilité. La dette technique a été réduite à un niveau négligeable (10 minutes) lié à la structure globale de l'application en script unique pour la vue principale.
