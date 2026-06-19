# Dossier de Conception - To-Do List

Ce document présente la conception technique du projet To-Do List : diagrammes UML, architecture système, modèle de la base de données et maquettes d'interface.

---

## 1. Architecture Système (3-Tiers Simplifié)

L'architecture est structurée en 3 couches distinctes pour assurer la séparation des responsabilités (separation of concerns) :

```mermaid
graph TD
    Client[Navigateur Web / Client HTML/CSS/JS] <-->|Requêtes HTTP / AJAX| WebServer[Serveur Web Apache / PHP]
    WebServer <-->|Requête SQL via PDO| Database[(Base de Données MySQL)]
```

- **Couche Présentation (Client)** : Fichiers HTML, styles CSS, scripts jQuery/JavaScript exécutés sur le navigateur pour l'interaction utilisateur.
- **Couche Logique Applicative (Serveur PHP)** : Traitement des requêtes, validation des données d'entrée, gestion de la sécurité (CSRF, XSS) et routage.
- **Couche Accès aux Données (Modèle / DB)** : Connexion PDO à MySQL et exécution des requêtes SQL paramétrées.

---

## 2. Diagrammes UML

### A. Diagramme de Cas d'Utilisation (Use Case)
Le diagramme suivant illustre les actions que l'utilisateur (Acteur principal) peut effectuer sur l'application.

```mermaid
usecaseDiagram
    actor Utilisateur
    Utilisateur --> (Consulter la liste des tâches)
    Utilisateur --> (Ajouter une tâche)
    Utilisateur --> (Cocher / Décocher une tâche)
    Utilisateur --> (Supprimer une tâche)
```

### B. Diagramme de Classes
Ce diagramme montre la structure logique du code PHP après refactorisation. Nous encapsulerons les accès à la base de données dans une classe `TodoRepository` pour découpler la logique SQL de la présentation.

```mermaid
classDiagram
    class db_conn {
        +PDO conn
        +getConnection() PDO
    }
    
    class Todo {
        +int id
        +string title
        +bool checked
        +string date_time
    }
    
    class TodoRepository {
        -PDO conn
        +__construct(PDO db)
        +getAllTodos() array
        +addTodo(string title) bool
        +toggleTodo(int id) string
        +deleteTodo(int id) bool
    }

    TodoRepository --> db_conn : utilise
    TodoRepository ..> Todo : manipule
```

### C. Diagramme de Séquence : Ajout de tâche
Ce diagramme détaille le flux d'exécution lors de l'ajout d'une tâche via AJAX ou formulaire.

```mermaid
sequenceDiagram
    autonumber
    actor U as Utilisateur
    participant V as Navigateur (index.php)
    participant C as Contrôleur (app/ajout.php)
    participant R as Repositories (TodoRepository)
    participant DB as Base de Données

    U->>V: Saisit le titre et clique sur "Ajouter"
    V->>C: Requête POST /app/ajout.php (title, csrf_token)
    activate C
    C->>C: Valide le jeton CSRF et le titre
    alt Données invalides (ex: titre vide)
        C-->>V: Redirection vers index.php?mess=error
    else Données valides
        C->>R: addTodo(title)
        activate R
        R->>DB: INSERT INTO todos (title) VALUES (?)
        DB-->>R: Succès de l'insertion
        R-->>C: true
        deactivate R
        C-->>V: Redirection index.php?mess=success
    end
    deactivate C
    V-->>U: Affiche la liste mise à jour
```

---

## 3. Modèle de la Base de Données (ERD)

Le système de persistance repose sur une unique table MySQL appelée `todos`.

```mermaid
erDiagram
    TODOS {
        int id PK "AUTO_INCREMENT"
        varchar title "NOT NULL, max 255"
        boolean checked "DEFAULT FALSE"
        timestamp date_time "DEFAULT CURRENT_TIMESTAMP"
    }
```

### Structure SQL (DDL) :
Le script d'initialisation de la table est défini dans `database.sql`.

---

## 4. Maquettes / Interface (Wireframe)

L'interface utilisateur se compose d'une seule page centralisée, épurée et optimisée pour tous les écrans (Responsive Design).

```
+-------------------------------------------------------------+
|                         TO-DO LIST                          |
+-------------------------------------------------------------+
|                                                             |
|  [ Saisir une nouvelle tâche...                ] [Ajouter +]|
|                                                             |
+-------------------------------------------------------------+
| Tâches en cours / complétées :                              |
|                                                             |
|  [ ] Faire les courses                            [x] (Suppr)|
|      créé: 2026-06-19 12:00:00                              |
|                                                             |
|  [x] Réviser le PAQ                                [x] (Suppr)|
|      créé: 2026-06-19 11:30:00                              |
|                                                             |
|  [ ] Finir le projet QA                            [x] (Suppr)|
|      créé: 2026-06-19 10:00:00                              |
|                                                             |
+-------------------------------------------------------------+
| (Si aucune tâche)                                           |
|       [ Image d'illustration: Liste vide ]                   |
|       "Aucune tâche pour le moment !"                      |
+-------------------------------------------------------------+
```

### Caractéristiques de l'Interface :
- **Feedback d'erreur** : Si l'utilisateur tente d'ajouter une tâche vide, le champ de saisie se borde de rouge avec un placeholder *"Ce champ est obligatoire"*.
- **Dynamisme** :
  - Cliquer sur la checkbox applique immédiatement un style barré/grisé au titre de la tâche associée.
  - Cliquer sur la croix rouge `x` (ou icône corbeille) fait disparaître la ligne de la tâche avec une transition de fondu de 600ms.
