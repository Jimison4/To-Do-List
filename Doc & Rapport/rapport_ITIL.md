# Rapport de Simulation ITIL - Gestion des Services Informatiques

Ce document décrit la modélisation et l'application des processus de la bibliothèque **ITIL v4** pour l'application To-Do List.

---

## 1. Gestion des Incidents (Incident Management)

L'objectif est de rétablir le service normal le plus rapidement possible en minimisant l'impact sur l'activité des utilisateurs.

### Incident INC-01 : Panne du serveur de base de données MySQL
* **Impact** : Majeur (Tous les utilisateurs sont bloqués).
* **Urgence** : Haute (L'application ne peut plus enregistrer ni lire les tâches).
* **Priorité** : **Critique (1)**.
* **Symptôme** : Affichage d'une page blanche ou d'une erreur fatale lors de l'accès à la To-Do List.
* **Solution de contournement (Workaround)** : Redirection temporaire des utilisateurs vers une page statique de maintenance via le serveur Apache (configuration `.htaccess`), indiquant que le service est momentanément indisponible.
* **Résolution** : Redémarrage du service MySQL (`systemctl restart mysql`) et vérification de la libération de l'espace disque sur le serveur de base de données.

### Incident INC-02 : Erreur système (Exception PDO non gérée)
* **Impact** : Moyen (Certains utilisateurs reçoivent des messages d'erreur).
* **Urgence** : Moyenne.
* **Priorité** : **Moyenne (3)**.
* **Symptôme** : Fuite d'informations sensibles (credentials et requêtes SQL) sur l'écran des utilisateurs lors d'un échec de connexion.
* **Résolution** : Application du correctif de sécurité consistant à capturer les exceptions PDO avec un bloc `try-catch` et loguer l'erreur côté serveur dans les logs internes.

### Incident INC-03 : Indisponibilité de l'application (Apache planté)
* **Impact** : Majeur.
* **Urgence** : Haute.
* **Priorité** : **Critique (1)**.
* **Symptôme** : Erreur de connexion au serveur (HTTP 502 / Connexion refusée).
* **Résolution** : Redémarrage du serveur web Apache et configuration d'un script de surveillance (cron job) pour redémarrer automatiquement le service s'il s'arrête de manière inattendue.

---

## 2. Gestion des Problèmes (Problem Management)

L'objectif est d'identifier les causes racines des incidents récurrents, de proposer des solutions permanentes et de documenter les erreurs connues (KEDB).

### Problème PRB-01 : Déconnexions SQL régulières causant des micro-coupures de service
* **Lien avec Incidents** : Lié à l'incident récurrent `INC-01` (MySQL inaccessible).
* **Analyse de Cause Racine (RCA)** : 
  - L'analyse des fichiers de log (`/var/log/mysql/error.log`) montre un dépassement du nombre maximal de connexions autorisées (`max_connections` atteint à cause de connexions PDO restées ouvertes inutilement).
* **Solution Permanente (KEDB)** : 
  - Configurer explicitement la fermeture des connexions PDO en affectant la variable de connexion à `null` (`$conn = null`) à la fin de chaque script d'écriture/lecture.
  - Ajuster la directive `max_connections` dans le fichier de configuration `my.cnf` de MySQL.

### Problème PRB-02 : Surcharges CPU épisodiques lors des heures d'affluence
* **Analyse de Cause Racine (RCA)** :
  - Les requêtes AJAX répétées sans temporisation (polling excessif) surchargent le processeur du serveur web Apache.
* **Solution Permanente** :
  - Optimiser les scripts asynchrones côté client pour éviter les rafraîchissements trop fréquents.
  - Mettre en place un système de mise en cache HTTP pour les ressources statiques.

---

## 3. Gestion des Changements (Change Management)

Le processus de gestion des changements garantit que les modifications apportées aux systèmes informatiques sont planifiées, évaluées, approuvées et déployées en minimisant les risques de régression.

### RFC-01 : Demande de Changement - Ajout d'une nouvelle fonctionnalité (Gestion des Priorités)
* **Description** : Permettre à l'utilisateur d'affecter un niveau de priorité (Basse, Moyenne, Haute) à chaque tâche créée.
* **Impact & Risque** : Faible sur le code existant, mais nécessite une modification du schéma de base de données.
* **Plan de retour arrière (Rollback plan)** : 
  - Sauvegarder la base de données MySQL avant le déploiement (`mysqldump`).
  - En cas d'échec du script de migration, restaurer la sauvegarde et restaurer la version précédente du code via Git (`git checkout v1.0.0`).
* **Approbation du CAB (Change Advisory Board)** : Approuvé pour déploiement lors de la fenêtre de maintenance du mardi matin à 4h00.

### RFC-02 : Demande de Changement - Modification de la base de données (Indexation)
* **Description** : Ajout d'un index sur la colonne `checked` et sur la colonne `id` de la table `todos` pour optimiser le tri décroissant sous forte charge.
* **Impact & Risque** : Moyen. Le verrouillage temporaire de la table pendant la création de l'index peut perturber l'application si celle-ci contient des millions d'enregistrements.
* **Plan de retour arrière** : Suppression de l'index : `ALTER TABLE todos DROP INDEX index_name;`.
* **Approbation du CAB** : Approuvé.

### RFC-03 : Demande de Changement - Mise à jour du système d'exploitation du serveur
* **Description** : Application des correctifs de sécurité critiques de l'OS Linux hébergeant l'application.
* **Impact & Risque** : Élevé (Nécessite un redémarrage complet du serveur physique/virtuel, entraînant une interruption temporaire de service).
* **Plan de retour arrière** : Restauration du snapshot de la machine virtuelle (VM) créé juste avant la mise à jour.
* **Approbation du CAB** : Planifié le dimanche soir à 23h00, avec notification préalable envoyée à l'ensemble des utilisateurs 48 heures à l'avance.
