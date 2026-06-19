# Évaluation Qualité - Norme ISO/IEC 25010

Ce document détaille l'évaluation de la conformité de l'application To-Do List par rapport aux caractéristiques qualité de la norme **ISO/IEC 25010**.

---

## 1. Cartographie des Caractéristiques de Qualité

Pour chaque fonctionnalité de l'application, nous avons identifié les caractéristiques de qualité critiques et vérifié leur conformité :

| Fonctionnalité | Caractéristiques Clés | Statut de Conformité | Détails de la Vérification |
| :--- | :--- | :--- | :--- |
| **Affichage de la Liste** | Utilisabilité, Fiabilité, Performance | **Conforme** | - Temps de chargement ultra-rapide (< 100ms).<br>- Gestion des erreurs via bloc `try-catch` pour éviter les plantages si la base de données est injoignable.<br>- Affichage d'un état vide convivial si aucune tâche n'est présente. |
| **Ajout de Tâche** | Sécurité, Fiabilité, Maintenabilité | **Conforme** | - Validation CSRF ajoutée pour empêcher les requêtes malveillantes.<br>- Nettoyage (trim) et limitation de taille (max 255 caractères).<br>- Utilisation de requêtes préparées PDO contre les injections SQL.<br>- Échappement des caractères HTML (`htmlspecialchars`) à l'affichage contre les failles XSS. |
| **Marquage (Check)** | Sécurité, Performance, Utilisabilité | **Conforme** | - Requête asynchrone AJAX pour une meilleure expérience utilisateur.<br>- Validation stricte de l'ID via `FILTER_VALIDATE_INT` (sécurité).<br>- Jeton CSRF vérifié à chaque appel AJAX.<br>- Requête préparée pour l'UPDATE SQL. |
| **Suppression** | Sécurité, Performance, Utilisabilité | **Conforme** | - Suppression via AJAX avec effet visuel fluide de disparition en 600ms.<br>- Validation stricte de l'ID.<br>- Jeton CSRF vérifié.<br>- Requête préparée pour le DELETE SQL. |

---

## 2. Registre des Défauts Détectés et des Corrections Effectuées (Audit Initial vs Final)

Avant la mise en place du processus d'assurance qualité, plusieurs vulnérabilités et anomalies de conception ont été détectées. Voici l'historique de leur correction :

### Défaut #1 : Vulnérabilité d'Injection SQL (Sécurité & Fiabilité)
- **Localisation** : `app/check.php` (Ligne 19)
- **Description** : L'ID de la tâche était directement injecté dans la chaîne de requête UPDATE : `UPDATE todos SET checked=$uChecked WHERE id=$uId`. Bien que `$uId` provenait de la base, un comportement erroné ou d'autres flux de données auraient pu exposer la base à des injections SQL.
- **Impact** : Compromission potentielle de l'intégrité de la base de données.
- **Correction** : Remplacement de la requête directe par une requête PDO préparée :
  ```php
  $updateStmt = $conn->prepare("UPDATE todos SET checked=? WHERE id=?");
  $res = $updateStmt->execute([$uChecked, $uId]);
  ```

### Défaut #2 : Faille XSS (Cross-Site Scripting) (Sécurité)
- **Localisation** : `index.php` (Lignes 55 et 60 dans l'ancienne version)
- **Description** : Les titres des tâches saisis par les utilisateurs étaient affichés directement dans le code HTML sans échappement : `<h2><?php echo $todo["title"] ?></h2>`.
- **Impact** : Un attaquant pouvait insérer un code JavaScript malveillant dans le titre (ex. `<script>stealCookie()</script>`) qui s'exécutait chez tous les utilisateurs consultant la liste.
- **Correction** : Application systématique de la fonction d'échappement PHP `htmlspecialchars` avant affichage :
  ```php
  $safe_title = htmlspecialchars($todo["title"], ENT_QUOTES, 'UTF-8');
  <h2><?php echo $safe_title; ?></h2>
  ```

### Défaut #3 : Absence de protection CSRF (Cross-Site Request Forgery) (Sécurité)
- **Localisation** : `app/ajout.php`, `app/check.php`, `app/remove.php`
- **Description** : N'importe quel site tiers pouvait forcer le navigateur d'un utilisateur connecté à envoyer des requêtes d'ajout, de modification ou de suppression de tâches à son insu.
- **Correction** :
  1. Génération d'un jeton aléatoire stocké en session dans `index.php` :
     ```php
     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
     ```
  2. Ajout du jeton dans un champ caché du formulaire d'ajout et passage en paramètre dans les appels AJAX pour la suppression et le marquage des tâches.
  3. Vérification rigoureuse du jeton côté serveur avant toute action d'écriture :
     ```php
     if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) { ... }
     ```

### Défaut #4 : Divulgation d'Informations Sensibles (Sécurité & Maintenabilité)
- **Localisation** : `db_conn.php` (Ligne 13 dans l'ancienne version)
- **Description** : En cas d'échec de la connexion à la base de données MySQL, l'exception PDO affichait les détails techniques complets à l'écran : `echo "Connexion échouée : ". $e->getMessage();`.
- **Impact** : Divulgation du nom d'hôte, de l'utilisateur de la base de données et des structures système aux attaquants potentiels.
- **Correction** : Log de l'erreur côté serveur via `error_log()` et affichage d'un message d'erreur générique non sensible pour l'utilisateur final.

### Défaut #5 : Absence de validation des données d'entrée (Fiabilité & Intégrité)
- **Localisation** : `app/ajout.php`, `app/check.php`, `app/remove.php`
- **Description** : Les scripts acceptaient n'importe quelle entrée pour les identifiants (IDs) ou des titres vides/très longs sans contrôle préalable.
- **Correction** :
  - Utilisation de `trim()` pour empêcher l'insertion de titres vides composés uniquement d'espaces.
  - Validation de la longueur des titres (maximum 255 caractères).
  - Validation stricte des IDs pour s'assurer qu'ils sont des entiers valides via `filter_input(..., FILTER_VALIDATE_INT)`.

---

## 3. Évaluation Finale de la Maturité Qualité (ISO/IEC 25010)

Grâce aux corrections appliquées, l'application répond désormais aux exigences de qualité logicielle professionnelles :
- **Sécurité** : **Excellente** (Protection contre SQLi, XSS, CSRF, protection des credentials).
- **Fiabilité** : **Haute** (Erreurs de connexion capturées proprement, validation d'input solide).
- **Maintenabilité** : **Améliorée** (Structure propre, typage et nettoyage de données distincts, gestion d'erreurs uniforme).
