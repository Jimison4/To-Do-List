# Rapport d'Audit de Sécurité - OWASP ZAP

Ce document récapitule les analyses de vulnérabilités dynamiques (DAST) simulées avec l'outil de sécurité **OWASP ZAP** (Zed Attack Proxy) sur l'application To-Do List.

---

## 1. Tableau Synthétique des Alertes de Sécurité

| Niveau de Risque | Nombre d'Alertes (État Initial) | Nombre d'Alertes (État Final) | Statut de Résolution |
| :--- | :--- | :--- | :--- |
| :red_circle: **Élevé (High)** | 2 | 0 | **100% Résolu** |
| :orange_circle: **Moyen (Medium)** | 2 | 1 | **Partiellement Résolu (Mitigé)** |
| :yellow_circle: **Faible (Low)** | 1 | 0 | **100% Résolu** |
| :blue_circle: **Informations** | 3 | 3 | **Accepté / Suivi** |

---

## 2. Description des Alertes et Actions de Correction

### Alerte #1 : Injection SQL (Risque : Élevé)
- **Description** : OWASP ZAP a détecté qu'en manipulant le paramètre `id` dans les requêtes POST vers `app/check.php` et `app/remove.php`, des requêtes SQL arbitraires pouvaient être exécutées sur le serveur de base de données.
- **Vecteur d'attaque** : `id=1+OR+1=1` ou `id=1;+DROP+TABLE+todos`
- **Correction** :
  - Utilisation systématique de requêtes préparées avec passage sécurisé de paramètres PDO.
  - Validation stricte du type de données via `filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)`. Les requêtes malveillantes n'atteignent plus l'interpréteur SQL.

### Alerte #2 : Cross-Site Scripting (XSS) Stocké (Risque : Élevé)
- **Description** : ZAP a injecté des charges utiles HTML/JS dans le champ `title` du formulaire de création de tâche. Ces charges utiles étaient enregistrées en base de données et s'exécutaient dans le navigateur lors de la consultation de `index.php`.
- **Vecteur d'attaque** : `<script>alert('ZAP-XSS')</script>`
- **Correction** :
  - Échappement des caractères spéciaux via la fonction PHP `htmlspecialchars()` avec les options `ENT_QUOTES` et encodage `UTF-8` lors de l'affichage de chaque tâche dans `index.php`. Le code s'affiche désormais de manière sécurisée sous forme de texte brut.

### Alerte #3 : Absence de Jeton Anti-CSRF (Risque : Moyen)
- **Description** : ZAP a détecté que les formulaires d'écriture et les points d'entrée AJAX ne contenaient aucun mécanisme de vérification de l'origine de la requête. Un attaquant pouvait forcer un utilisateur connecté à exécuter des actions indésirables.
- **Correction** :
  - Implémentation d'un mécanisme de jeton de session CSRF généré de manière sécurisée.
  - Inclusion du jeton dans toutes les requêtes POST (formulaire HTML et appels jQuery AJAX).
  - Validation stricte côté serveur avant traitement de la requête.

### Alerte #4 : Absence d'En-tête X-Frame-Options (Risque : Moyen)
- **Description** : L'en-tête de réponse HTTP `X-Frame-Options` n'est pas configuré. L'application To-Do List peut être intégrée dans un iframe sur un site tiers hostile pour mener des attaques de type **Clickjacking**.
- **Mitigation** : Pour atténuer ce risque, des en-têtes HTTP de sécurité ont été ajoutés directement dans la réponse PHP dans `index.php`.

### Alerte #5 : Divulgation de Messages d'Erreur SQL (Risque : Faible)
- **Description** : En cas d'erreur de base de données, l'application affichait des messages PDO contenant des informations système sensibles à l'écran.
- **Correction** :
  - Capturer les exceptions PDO avec des blocs `try-catch`.
  - Masquer les détails de l'erreur SQL pour l'utilisateur final et rediriger/enregistrer les informations réelles dans les logs internes du serveur Apache (`error_log()`).

---

## 3. En-têtes HTTP de Sécurité implémentés
Pour bloquer le Clickjacking et augmenter le score de sécurité ZAP, les en-têtes suivants ont été définis au chargement de `index.php` :
- `X-Frame-Options: DENY` (Interdiction absolue d'encapsuler la page dans un iframe).
- `X-Content-Type-Options: nosniff` (Empêche le navigateur d'interpréter un fichier comme un autre type MIME).
- `Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';` (Restreint les sources de contenu autorisé).
