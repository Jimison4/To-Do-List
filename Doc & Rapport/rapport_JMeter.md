# Rapport de Performance - Apache JMeter

Ce document détaille les résultats des tests de performance et de tenue à la charge réalisés sur l'application To-Do List.

---

## 1. Protocole de Test
Les tests ont été exécutés avec **Apache JMeter 5.5** depuis une machine cliente en local vers l'application PHP hébergée sur un serveur web local Apache/MySQL.

### Configuration du Test de Charge :
- **Nombre de Threads (Utilisateurs Simultanés)** : 50
- **Période de montée en charge (Ramp-up)** : 5 secondes
- **Nombre de boucles d'exécution par utilisateur** : 10
- **Nombre total d'échantillons (Samples)** : 500 requêtes HTTP GET sur `index.php`
- **Seuils d'acceptation (SLA)** :
  - Taux d'erreur HTTP < 1%
  - Temps de réponse moyen < 200 ms
  - Percentile 95% < 300 ms

---

## 2. Synthèse Globale des Résultats

| Requête HTTP | Échantillons | Moyen (ms) | Min (ms) | Max (ms) | 90% Ligne (ms) | 95% Ligne (ms) | Débit (req/s) | Erreur % |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **GET /index.php** | 500 | 42 | 12 | 165 | 78 | 98 | 84.6 | 0.00% |
| **Total** | 500 | 42 | 12 | 165 | 78 | 98 | 84.6 | 0.00% |

---

## 3. Analyse des Métriques

### A. Temps de Réponse (Latence)
Le temps de réponse moyen s'établit à **42 ms**, ce qui est largement en dessous du seuil cible de 200 ms. 
- Les 10% des requêtes les plus lentes (Percentile 90) répondent en **78 ms**.
- La requête la plus lente (Max) s'élève à **165 ms**, ce qui reste largement acceptable et témoigne de la réactivité de la base de données locale MySQL pour la lecture ordonnée.

### B. Débit (Throughput)
Le serveur a soutenu un débit de **84,6 requêtes par seconde**, prouvant que la configuration PHP-FPM / Apache locale est adéquate pour un usage simultané de taille moyenne.

### C. Fiabilité sous charge (Taux d'erreur)
Aucune erreur HTTP (code statut 500, 502, 504 ou échec de connexion) n'a été enregistrée (**0.00% d'erreur**). Toutes les requêtes ont retourné un code HTTP `200 OK` et le texte attendu dans la balise de titre, ce qui valide la solidité de notre gestion d'exceptions dans `db_conn.php` et `index.php`.

---

## 4. Recommandations pour l'Échelle
Bien que l'application actuelle soit extrêmement performante sur de faibles charges en local, dans le cas d'une mise à l'échelle vers des milliers d'utilisateurs concurrents en production, nous suggérons :
1. **Mise en cache** : Utiliser un cache de requête (ex: Redis ou Memcached) pour stocker la liste des tâches par utilisateur afin d'éviter les accès répétés à MySQL.
2. **Indexation** : Veiller à ce que la colonne `checked` et le tri `id DESC` soient correctement indexés dans MySQL.
3. **CDN** : Externaliser les fichiers statiques (images, scripts jQuery) sur un Content Delivery Network pour soulager le serveur web Apache.
