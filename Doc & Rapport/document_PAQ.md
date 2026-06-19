# Plan d'Assurance Qualité (PAQ) - Projet To-Do List

---

## 1. Présentation du Projet
Ce projet consiste en une application web de gestion de tâches (To-Do List). Elle permet aux utilisateurs de lister, d'ajouter, de valider (cocher/décocher) et de supprimer des tâches quotidiennes. Le développement s'appuie sur une pile technologique légère : PHP (serveur), MySQL (base de données), HTML/CSS (design) et jQuery (requêtes asynchrones AJAX).

L'objectif de ce projet n'est pas seulement de fournir un outil fonctionnel, mais d'appliquer un processus complet d'assurance qualité logicielle (QA) s'inspirant des standards industriels.

---

## 2. Objectifs du Système
L'application doit répondre aux besoins suivants :
- **Simplicité d'utilisation** : Une interface moderne, claire et intuitive pour l'utilisateur final.
- **Réactivité** : Mise à jour en temps réel (via AJAX) sans recharger complètement la page lors de la complétion ou de la suppression des tâches.
- **Sécurité** : Protection des données saisies contre les attaques courantes (injections SQL, failles XSS, requêtes forgées CSRF).
- **Stabilité et Disponibilité** : Fonctionnement sans interruption majeure et gestion des erreurs de connexion à la base de données.

---

## 3. Fonctionnalités Prévues
Le périmètre fonctionnel de la V1 comprend :
1. **Affichage de la liste** : Récupération et affichage ordonné (les plus récentes en premier) de toutes les tâches stockées en base de données.
2. **Ajout de tâche** : Formulaire permettant de créer une nouvelle tâche en saisissant un titre (validation du champ obligatoire).
3. **Marquage de tâche** : Case à cocher permettant de basculer l'état d'une tâche (Complétée / Non complétée) de façon asynchrone.
4. **Suppression de tâche** : Bouton permettant de retirer définitivement une tâche de la liste avec un effet visuel fluide.
5. **Gestion des tâches vides** : Affichage d'un état vide (illustration et texte) lorsque la liste ne contient aucune tâche.

---

## 4. Normes et Standards Utilisés
Pour garantir la qualité du code et des processus, les référentiels suivants sont adoptés :
- **PSR-12** (PHP Standard Recommendation) : Pour le style de codage PHP afin de maximiser la lisibilité et la maintenabilité.
- **OWASP Top 10** : Directives de sécurité pour contrer les injections SQL et les failles XSS.
- **ISO/IEC 25010** : Modèle d'évaluation de la qualité des produits logiciels.
- **ITIL v4** : Pour la gestion des services informatiques (incidents, problèmes, changements).
- **CMMI** : Pour l'évaluation de la maturité des processus du projet.

---

## 5. Critères de Qualité selon ISO/IEC 25010
Nous ciblons les caractéristiques qualité suivantes :

| Caractéristique | Sous-caractéristique concernée | Critère de validation / Cible |
| :--- | :--- | :--- |
| **Sécurité** | Confidentialité, Intégrité | Pas de failles SQL, XSS ou CSRF. Données validées et nettoyées. |
| **Performance** | Temps de réponse | Chargement de la page principale sous 200ms en local. Requêtes AJAX < 100ms. |
| **Maintenabilité** | Modularité, Analysabilité | Séparation de la logique métier (PHP) et de l'affichage (HTML/CSS). Code documenté. |
| **Fiabilité** | Tolérance aux pannes | Les erreurs de base de données ne bloquent pas l'application et affichent un message d'erreur générique sécurisé. |
| **Utilisabilité** | Esthétique, Facilité d'apprentissage | Interface responsive, contrastes respectant les normes WCAG, retours visuels interactifs. |
| **Compatibilité** | Coexistence, Interopérabilité | Fonctionnement identique sur Chrome, Firefox, Safari et Edge. |
| **Portabilité** | Facilité d'installation | Facilement déployable sur n'importe quel serveur supportant PHP 7.4+ et MySQL 5.7+. |

---

## 6. Procédure de Développement
L'équipe applique un flux de travail Git strict (**Git Flow simplifié**) :
- **Branche `main`** : Contient uniquement le code de production stable et testé.
- **Branche `develop`** : Branche d'intégration des fonctionnalités.
- **Branches de fonctionnalités (`feature/nom-feature`)** : Créées à partir de `develop` pour chaque tâche de développement, et fusionnées via Pull Request après relecture de code.
- **Commits réguliers** : Messages de commit standardisés (ex: `feat: add CSRF token to add form`, `fix: prepare SQL statements in remove.php`).

---

## 7. Stratégie de Tests
Le processus de test se décompose en quatre niveaux :
1. **Tests Fonctionnels** : Vérifier que chaque cas d'usage (ajout, modification, suppression, affichage) se comporte comme attendu dans des conditions nominales.
2. **Tests de Validation (Recette)** : Valider la conformité du comportement général face aux attentes de l'utilisateur final.
3. **Tests de Sécurité** : Rechercher des failles de sécurité via des analyses statiques et dynamiques (simulées via OWASP ZAP).
4. **Tests de Performance** : Tester le comportement de l'application sous charge (simulé avec Apache JMeter) pour s'assurer que le temps de réponse reste dans les limites acceptables.

---

## 8. Procédure de Validation (Recette)
Avant toute mise en production ou livraison finale :
- Tous les tests fonctionnels doivent passer avec un taux de réussite de **100%**.
- Les failles de sécurité de niveau "Élevé" (High) ou "Critique" doivent être totalement résolues.
- Une revue de code par les pairs doit être réalisée pour chaque Pull Request.
- Un rapport final de recette doit être validé par le responsable qualité (le testeur).

---

## 9. Gestion des Anomalies (Bugs)
Le cycle de vie d'une anomalie suit le schéma standard :
1. **Détection et Saisie** : Enregistrement de l'anomalie dans le registre (simulation GLPI) avec : Titre, Description, Étapes de reproduction, Gravité (Bloquant, Majeur, Mineur), Priorité.
2. **Assignation** : Attribution à un développeur pour analyse.
3. **Résolution** : Correction dans une branche de correctif (`bugfix/nom-bug`).
4. **Vérification** : Test du correctif par le testeur.
5. **Clôture** : Fermeture du ticket après validation.

---

## 10. Outils Qualité Utilisés
- **Gestion de version** : Git & GitHub (suivi des versions, pull requests, historique).
- **Analyse statique de code** : SonarQube (vérification de la dette technique, conformité PSR-12, failles potentielles).
- **Scanner de sécurité** : OWASP ZAP (détection des vulnérabilités web).
- **Tests de charge et performance** : Apache JMeter.
- **Gestion des services et anomalies** : GLPI / Zammad (gestion d'incidents, demandes de changements).
