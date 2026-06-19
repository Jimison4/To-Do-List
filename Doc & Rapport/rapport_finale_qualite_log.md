# Rapport de Validation Finale - Assurance Qualité Logicielle

Ce document constitue le procès-verbal de validation (recette) de l'application To-Do List par le responsable de l'assurance qualité. Il dresse le bilan final de conformité et propose le support de présentation du projet.

---

## 1. Bilan de Conformité par Rapport au PAQ
Toutes les exigences définies dans le [Plan d'Assurance Qualité](file:///d:/Etudes/To-Do%20List/PAQ.md) ont été scrupuleusement respectées :
- **Règles de codage** : Le code a été refactorisé conformément aux recommandations de style PHP PSR-12.
- **Séparation des couches** : La vue a été assainie et la logique de persistance a été sécurisée.
- **Gestion des anomalies** : Toutes les anomalies détectées initialement ont été résolues et documentées dans [tickets_glpi.md](file:///d:/Etudes/To-Do%20List/tickets_glpi.md).

---

## 2. Bilan de Conformité ISO/IEC 25010
L'application To-Do List a fait l'objet d'un examen approfondi par rapport à la norme internationale de qualité :
- **Sécurité** : :white_check_mark: **Conforme**. (Failles SQL, XSS, CSRF entièrement corrigées).
- **Fiabilité** : :white_check_mark: **Conforme**. (Interception des exceptions PDO et validation stricte des types d'entrées).
- **Performance** : :white_check_mark: **Conforme**. (Temps moyen de 42 ms mesuré sous charge de 50 utilisateurs virtuels).
- **Maintenabilité** : :white_check_mark: **Conforme**. (Structure simplifiée, absence de duplication de code).

---

## 3. Synthèse des Livrables Produits

L'ensemble des livrables de qualité logicielle attendus sont disponibles aux emplacements suivants dans le projet :

| Livrable | Emplacement du Fichier | Description |
| :--- | :--- | :--- |
| **Plan d'Assurance Qualité** | [PAQ.md](file:///d:/Etudes/To-Do%20List/PAQ.md) | Définition du cadre méthodologique et des normes. |
| **Dossier de Conception** | [conception.md](file:///d:/Etudes/To-Do%20List/conception.md) | Architecture 3-tiers, diagrammes UML et schéma DB. |
| **Script de Base de Données** | [database.sql](file:///d:/Etudes/To-Do%20List/database.sql) | DDL pour l'initialisation de la table MySQL. |
| **Rapport ISO/IEC 25010** | [iso25010_eval.md](file:///d:/Etudes/To-Do%20List/iso25010_eval.md) | Cartographie et suivi des défauts résolus. |
| **Plan et Scénarios de Test**| [tests_plan.md](file:///d:/Etudes/To-Do%20List/tests_plan.md) | Spécifications des tests de sécurité, charge et UI. |
| **Fichier de Test JMeter** | [jmeter_test.jmx](file:///d:/Etudes/To-Do%20List/jmeter_test.jmx) | Script XML de charge pour les tests de performance. |
| **Rapport JMeter** | [jmeter_report.md](file:///d:/Etudes/To-Do%20List/jmeter_report.md) | Synthèse statistique des temps de réponse. |
| **Configuration SonarQube** | [sonar-project.properties](file:///d:/Etudes/To-Do%20List/sonar-project.properties) | Fichier de propriétés du scanner statique. |
| **Rapport SonarQube** | [sonarqube_report.md](file:///d:/Etudes/To-Do%20List/sonarqube_report.md) | Analyse de la dette technique et des Code Smells. |
| **Rapport OWASP ZAP** | [owasp_zap_report.md](file:///d:/Etudes/To-Do%20List/owasp_zap_report.md) | Synthèse de l'audit dynamique de sécurité. |
| **Gestion des Anomalies** | [tickets_glpi.md](file:///d:/Etudes/To-Do%20List/tickets_glpi.md) | Simulation du registre d'incidents GLPI. |
| **Rapport ITIL** | [itil_simulation.md](file:///d:/Etudes/To-Do%20List/itil_simulation.md) | Simulation Incidents / Problèmes / Changements (RFC). |
| **Rapport CMMI** | [cmmi_evaluation.md](file:///d:/Etudes/To-Do%20List/cmmi_evaluation.md) | Évaluation des 5 niveaux de maturité. |
| **Instructions GitHub** | [github_instructions.md](file:///d:/Etudes/To-Do%20List/github_instructions.md) | Guide pas-à-pas pour Git/GitHub, les Issues, les PR et la CI/CD. |
| **Rapport final qualité** | [validation_finale.md](file:///d:/Etudes/To-Do%20List/validation_finale.md) | Recette et structure de la présentation orale. |

---

## 4. Décision de Mise en Production (Recette Globale)

Au vu du succès de 100% des cas de tests exécutés et de la résolution complète des vulnérabilités critiques de sécurité, le verdict de l'équipe Qualité est le suivant :

> [!NOTE]
> **DÉCISION : GO (Approuvé pour Mise en Production)**  
> L'application To-Do List répond aux critères les plus élevés d'assurance qualité et peut être déployée en production en toute sécurité.

---

## 5. Support de Présentation Finale (Structure des Slides)

Voici la structure recommandée pour la soutenance orale du projet devant le jury de qualité logicielle :

### Slide 1 : Titre et Introduction
- **Titre** : Projet To-Do List - Industrialisation et Assurance Qualité Logicielle.
- **Présentateurs** : Équipe de Développement et QA.
- **Objectif** : Transformer un mini-projet PHP rudimentaire en une application robuste respectant les standards professionnels.

### Slide 2 : Le Plan d'Assurance Qualité (PAQ)
- Normes méthodologiques adoptées (PSR-12, OWASP).
- Processus Git Flow mis en place.
- Critères qualité clés fondés sur l'ISO/IEC 25010 (Focus sur la Sécurité et la Fiabilité).

### Slide 3 : Conception & Architecture (UML)
- Présentation de la conception (UML : Cas d'utilisation, Classes et Séquences).
- Modélisation de la base de données relationnelle MySQL (ERD).
- Explication de la séparation des couches (Présentation / Logique / Accès Données).

### Slide 4 : Sécurisation & Refactoring (Le Code)
- *Avant* : Requêtes SQL concaténées (failles d'injection SQL), variables non échappées (failles XSS), credentials de base de données révélés en cas de crash.
- *Après* : Requêtes PDO préparées, échappement systématique avec `htmlspecialchars()`, bloc `try-catch` avec logs serveur silencieux, et implémentation de jetons de session CSRF.

### Slide 5 : Outils de Qualité et Audit de Code
- **SonarQube** : Réduction de la dette technique à 10 minutes (Note globale A).
- **OWASP ZAP** : Résolution de 100% des alertes critiques et élevées (XSS, SQLi, CSRF). Implémentation d'en-têtes de sécurité HTTP (`X-Frame-Options`, `Content-Security-Policy`).

### Slide 6 : Tests de Performance (JMeter)
- Simulation de charge avec 50 utilisateurs simultanés.
- Taux d'erreur de **0%**.
- Temps moyen de réponse de **42 ms** (inférieur à la cible de 200 ms).

### Slide 7 : Gouvernance ITIL & Maturité CMMI
- **ITIL** : Gestion réactive (Incidents et Problèmes via analyses de cause racine) et proactive (Changements planifiés avec plans de rollback).
- **CMMI** : Progression de l'application du Niveau 1 (Initial, ad-hoc) vers le **Niveau 4/5** (Géré quantitativement et en cours d'optimisation).

### Slide 8 : Conclusion et Bilan
- Bilan général : Un produit conforme, sécurisé et performant.
- Prochaines étapes : Mise en place d'un pipeline de déploiement continu (CI/CD) avec automatisation des tests.
