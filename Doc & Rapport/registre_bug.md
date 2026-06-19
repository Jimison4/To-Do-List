# Registre d'Anomalies et d'Incidents - Simulation GLPI / Zammad

Ce document simule le registre des tickets d'incidents et d'anomalies de notre outil ITSM (GLPI) utilisé par le service support et l'équipe QA.

---

## 1. Tableau de Bord Global des Tickets

| ID Ticket | Date Ouverture | Catégorie | Priorité | Titre du Ticket | Assigné à | Statut | Date Résolution |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **INC-2026-001** | 19/06/2026 10:15 | Sécurité / Injection SQL | :red_circle: Très Haute | Faille d'injection SQL potentielle dans check.php | Dév Sec | **Clos** | 19/06/2026 14:00 |
| **INC-2026-002** | 19/06/2026 10:30 | Sécurité / XSS | :red_circle: Très Haute | Faille de Cross-Site Scripting (XSS) stocké | Dév Front | **Clos** | 19/06/2026 14:45 |
| **INC-2026-003** | 19/06/2026 11:00 | Sécurité / CSRF | :orange_circle: Haute | Absence de jetons CSRF sur les requêtes d'écriture | Dév Sec | **Clos** | 19/06/2026 15:30 |
| **INC-2026-004** | 19/06/2026 11:20 | Sécurité / Infosys | :yellow_circle: Moyenne | Fuite de credentials/structure SQL en cas de panne de base de données | Dév Back | **Clos** | 19/06/2026 16:15 |
| **INC-2026-005** | 19/06/2026 11:45 | Fonctionnel / Validation | :large_blue_circle: Basse | Ajout de tâches vides avec des espaces possible | Dév Back | **Clos** | 19/06/2026 16:45 |

---

## 2. Fiches Détail des Tickets d'Anomalies

### [Ticket INC-2026-001] Faille d'injection SQL potentielle dans check.php
* **Demandeur** : Auditeur Sécurité externe (via scan OWASP ZAP)
* **Description** : L'ID passé par la méthode POST n'est pas assaini et est inséré directement dans la requête `UPDATE todos SET checked=$uChecked WHERE id=$uId`.
* **Analyse de cause racine (RCA)** : Utilisation de `query()` avec des variables concatenées au lieu de requêtes préparées `prepare()`.
* **Action Corrective** : 
  - Restructuration du script `app/check.php` avec une requête PDO préparée.
  - Validation du paramètre `id` par `FILTER_VALIDATE_INT`.
* **Validation QA** : Validé par tests d'injection de payloads SQL. Résolu.

---

### [Ticket INC-2026-002] Faille de Cross-Site Scripting (XSS) stocké dans la liste
* **Demandeur** : Testeur QA
* **Description** : Lors de la saisie d'un titre de tâche contenant des balises `<script>`, le script s'exécute sur le navigateur des utilisateurs lors de l'affichage de la page d'accueil.
* **Analyse de cause racine (RCA)** : Affichage direct de la valeur brute du champ de la base de données sans encodage de caractères.
* **Action Corrective** : Enveloppement de la variable `$todo['title']` par `htmlspecialchars()` dans `index.php`.
* **Validation QA** : Validation par insertion de la charge `<script>alert('XSS')</script>`. Le script s'affiche comme texte inoffensif. Résolu.

---

### [Ticket INC-2026-003] Absence de jetons CSRF sur les requêtes d'écriture
* **Demandeur** : Auditeur Sécurité externe
* **Description** : Risque d'exécution de requêtes forgées par des tiers. Une victime peut être forcée d'ajouter/supprimer des tâches si elle consulte un site tiers malveillant.
* **Action Corrective** : Implémentation d'une génération de jeton de session CSRF côté serveur et vérification systématique sur les actions d'écriture (`ajout.php`, `check.php`, `remove.php`).
* **Validation QA** : Tentative de soumission d'une requête AJAX sans token. Le serveur retourne HTTP 403 Forbidden. Résolu.

---

### [Ticket INC-2026-004] Fuite de credentials PDO en cas de panne MySQL
* **Demandeur** : Support N2 (Incident de production simulé)
* **Description** : Lors d'une panne du serveur MySQL, la page d'accueil affiche l'exception PDO brute révélant l'hôte, le mot de passe et le nom d'utilisateur de la base de données.
* **Action Corrective** : Ajout d'un bloc `try-catch` dans `db_conn.php` qui écrit le détail technique dans le fichier de log local du serveur et affiche un message sécurisé générique.
* **Validation QA** : Serveur MySQL coupé manuellement. La page affiche : *"Une erreur de connexion est survenue. Veuillez réessayer plus tard."*. Les credentials ne fuitent plus. Résolu.

---

### [Ticket INC-2026-005] Ajout de tâches vides avec des espaces
* **Demandeur** : Client / Utilisateur final
* **Description** : Il est possible de soumettre des tâches contenant uniquement des espaces (ex : "      "). L'affichage montre une boîte de tâche vide, ce qui pollue l'interface.
* **Action Corrective** : Ajout de la fonction `trim()` côté serveur dans `app/ajout.php` avant de vérifier si le titre est vide.
* **Validation QA** : Soumission d'une tâche contenant uniquement des espaces. Le formulaire renvoie une erreur de validation. Résolu.
