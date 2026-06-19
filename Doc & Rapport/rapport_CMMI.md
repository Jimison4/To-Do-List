# Rapport d'Évaluation de la Maturité - Cadre CMMI

Ce rapport évalue la maturité des processus du projet To-Do List selon le modèle de référence **CMMI** (Capability Maturity Model Integration) pour le développement.

---

## 1. Vue d'Ensemble des Niveaux de Maturité CMMI

Le modèle CMMI évalue les organisations sur 5 niveaux de maturité des processus :

```
Niveau 5 : Optimisé (Optimizing)    <-- Focus sur l'amélioration continue
Niveau 4 : Géré (Managed)           <-- Processus mesurés quantitativement
Niveau 3 : Défini (Defined)         <-- Processus standardisés et documentés
Niveau 2 : Répétable (Repeatable)   <-- Gestion de projet de base, suivi de tâches
Niveau 1 : Initial (Initial)        <-- Processus ad-hoc, réactifs et non structurés
```

---

## 2. Évaluation de l'Application To-Do List

Voici l'analyse détaillée du niveau de maturité atteint à chaque étape du projet :

### Niveau 1 : Initial (État de départ du projet)
* **Description** : Les processus sont imprévisibles, mal contrôlés et réactifs.
* **Évaluation du Projet** : **Validé (Dépassé)**.
  - *Avant la démarche QA* : Le code PHP contenait des failles de sécurité majeures, aucun plan de test n'existait, et le développement n'était régi par aucun document d'architecture. Le succès reposait uniquement sur la programmation brute.

### Niveau 2 : Répétable / Géré
* **Description** : Les processus de gestion de projet sont planifiés et exécutés. Les exigences, les ressources et les configurations sont gérées.
* **Évaluation du Projet** : **Atteint**.
  - *Actions mises en œuvre* : Utilisation systématique de Git pour le versionnage, définition d'une liste de tâches claire dans `task.md`, et mise en place d'un suivi de tickets d'anomalies (simulation GLPI).

### Niveau 3 : Défini
* **Description** : Les processus sont documentés, standardisés et intégrés à l'ensemble du projet.
* **Évaluation du Projet** : **Atteint**.
  - *Actions mises en œuvre* : Rédaction du Plan d'Assurance Qualité (`PAQ.md`), élaboration d'un dossier de conception complet (`conception.md`) avec schémas d'architecture et diagrammes UML standardisés, et cartographie vis-à-vis des caractéristiques qualité ISO/IEC 25010.

### Niveau 4 : Géré Quantitativement
* **Description** : Les objectifs quantitatifs de performance des processus et de qualité sont établis et mesurés.
* **Évaluation du Projet** : **Atteint**.
  - *Actions mises en œuvre* : Utilisation de SonarQube pour mesurer la dette technique (réduite à 10 minutes) et d'Apache JMeter pour valider des cibles quantitatives de performance (temps de réponse moyen de 42ms sous charge, 0% de taux d'erreur).

### Niveau 5 : Optimisé / En Optimisation
* **Description** : L'organisation se concentre sur l'amélioration continue de ses performances à l'aide de retours d'expérience et d'innovations technologiques.
* **Évaluation du Projet** : **En cours d'institutionnalisation**.
  - *Actions mises en œuvre* : Application des principes ITIL (Gestion des Problèmes et Analyse des causes racines pour éviter la récurrence des incidents ; Gestion des Changements avec plans de rollback pour atténuer les risques lors des mises à jour).

---

## 3. Plan d'Action pour Maintenir le Niveau de Maturité
Pour consolider notre position au **Niveau 4/5**, nous préconisons :
1. **Automatisation CI/CD** : Intégrer les analyses SonarScanner et les tests de non-régression dans un pipeline GitHub Actions afin que chaque commit soit audité automatiquement.
2. **Suivi des métriques en production** : Surveiller le temps de réponse réel des utilisateurs via un outil de monitoring (APM) afin de nourrir la boucle d'amélioration continue.
