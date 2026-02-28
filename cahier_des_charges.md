# 📄 Cahier des Charges : Projet BikeTours

## 1. Présentation du Projet
**BikeTours** est une plateforme Premium de location de vélos et d'organisation de circuits touristiques guidés dans la région de Beni Mellal et du Moyen Atlas, Maroc. L'objectif est d'offrir une expérience utilisateur fluide pour la découverte et la réservation de matériel de cyclisme et d'excursions.

---

## 2. Objectifs du Site
- **Visibilité** : Présenter la flotte de vélos et les circuits disponibles.
- **Conversion** : Faciliter la prise de contact et la demande de réservation.
- **Gestion** : Offrir aux administrateurs un outil simple pour gérer les demandes en temps réel.
- **Accessibilité** : Proposer une interface multilingue (FR, EN, AR) pour une clientèle locale et internationale.

---

## 3. Spécifications Fonctionnelles

### 3.1. Interface Publique (Frontend)
- **Landing Page** : Présentation dynamique avec effets de verre (glassmorphism).
- **Catalogue de Flotte** : Affichage des vélos (VTT, Électrique, Ville) avec prix et localisation.
- **Catalogue d'Expériences** : Présentation des circuits guidés avec durée et tarifs.
- **Système de Réservation** : Formulaire modal pour envoyer une demande de réservation reliée à un vélo spécifique.
- **Formulaire de Contact** : Envoi de messages via AJAX pour une expérience sans rechargement.
- **Multilingue** : Basculement dynamique entre le Français, l'Anglais et l'Arabe.

### 3.2. Interface Administration (Backend)
- **Authentification** : Système de login sécurisé pour les administrateurs.
- **Tableau de Bord** : Vue d'ensemble des statistiques (vols, messages, vélos).
- **Gestion des Réservations** :
  - Liste chronologique des demandes.
  - Changement de statut (En attente / Confirmé).
  - Suppression des entrées.
- **Intégration WhatsApp** : Bouton d'action directe pour contacter le client sur WhatsApp avec un message pré-rempli.

---

## 4. Spécifications Techniques

### 4.1. Architecture logicielle
Le projet respecte une structure modulaire pour faciliter la maintenance :
- **Assets** : Séparation des fichiers CSS, JS et Images.
- **Includes** : Centralisation de la logique coeur (DB, Auth, Lang).
- **Handlers** : Traitement isolé des formulaires (Contact, Réservation).

### 4.2. Technologies Utilisées
- **Langages** : HTML5, CSS3, JavaScript (ES6+), PHP 8.x.
- **Base de données** : MySQL via l'interface PDO (sécurité contre les injections SQL).
- **Librairies** : AOS (Animations on Scroll), FontAwesome.

### 4.3. Sécurité
- Sessions PHP sécurisées pour l'administration.
- Utilisation de requêtes préparées (PDO) pour toutes les interactions DB.
- Validation et assainissement des entrées utilisateurs (XSS protection).

---

## 5. Modèle de Données (Base de Données)
- **Table `bikes`** : ID, Nom, Type, Prix/Heure, Image, Localisation.
- **Table `trips`** : ID, Nom, Description, Prix, Durée, Image, Localisation.
- **Table `reservations`** : ID, Bike_ID, Email, Téléphone, Statut (ENUM), Date.
- **Table `contact_submissions`** : ID, Nom, Email, Sujet, Message, Date.
- **Table `admins`** : ID, Username, Password_Hash.

---

## 6. Charte Graphique
- **Style** : Dark Mode Premium / Cyber-Glass.
- **Couleurs** : Orange (Primaire : `#FF4500`), Noir Anthracite, Blanc pur.
- **Typographie** : Montserrat (Titres) et Poppins (Corps).

---
*Document généré le 01 Mars 2026 pour le projet BikeTours.*
