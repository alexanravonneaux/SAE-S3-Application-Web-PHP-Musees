# 🏛️ SAE S3 — Application Web PHP — Musées de France (VCOD)

![Formation](https://img.shields.io/badge/BUT-VCOD-blue)
![Semestre](https://img.shields.io/badge/Semestre-3-green)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)

**Auteur** : Alexan RAVONNEAUX | **IUT de Niort** – Université de Poitiers | **S3 VCOD (2025-2026)**

---

## 📋 Description

Application web dynamique développée en PHP sur les données des Musées de France. L'application permet de consulter, rechercher et filtrer les musées français depuis une base de données MySQL. Elle intègre une architecture MVC, la gestion de sessions et des formulaires sécurisés.

## 🎯 Objectifs pédagogiques
- Développer une application web dynamique en PHP (architecture MVC)
- Connecter PHP à une base de données MySQL (PDO)
- Implémenter une recherche et des filtres sur les données
- Sécuriser les formulaires (injections SQL, XSS)

## 🔧 Technologies

| Outil | Rôle |
|-------|------|
| PHP 8 | Back-end et logique métier |
| MySQL | Stockage des données musées |
| HTML5/CSS3 | Interface utilisateur |
| PDO | Connexion sécurisée à la BDD |

## 📂 Structure

`
SAE5_Application_Web_PHP_Musees/
├── README.md
├── index.php          # Page principale
├── config/            # Configuration BDD
├── models/            # Modèles (requêtes SQL)
├── views/             # Templates HTML/PHP
├── controllers/       # Logique de contrôle
└── assets/            # CSS, JS, images
`

## 🚀 Utilisation

1. Configurer un serveur PHP (XAMPP/WAMP ou équivalent)
2. Créer la base de données et importer le schéma SQL
3. Configurer config/db.php avec vos paramètres
4. Accéder à http://localhost/SAE5_Application_Web_PHP_Musees/

## 📊 Résultats
- Application CRUD complète sur les musées français
- Recherche full-text et filtres par région/type
- Interface responsive et sécurisée
