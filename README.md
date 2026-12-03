<div align="center">

<img src="docs/screenshots/login.png" alt="Page de connexion PIGO" width="720">

# PIGO — Plateforme Numérique de Gestion d'une ONG

**Centraliser bénéficiaires, bénévoles, donateurs, dons, ressources, projets et activités dans une seule application web sécurisée.**

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-pigo1-4479A1?logo=mysql&logoColor=white)
![WampServer](https://img.shields.io/badge/WampServer-local-0B7285)
![Licence](https://img.shields.io/badge/Licence-MIT-087F5B)

*Projet de Licence 3 Informatique — Université de Djibouti, Faculté des Sciences — module Gestion de projet*

</div>

---

## 📋 Sommaire

1. [Description du projet](#-description-du-projet)
2. [Objectifs](#-objectifs)
3. [Présentation de l'équipe](#-présentation-de-léquipe)
4. [Technologies utilisées](#️-technologies-utilisées)
5. [Fonctionnalités](#-fonctionnalités)
6. [Aperçu de la plateforme](#-aperçu-de-la-plateforme)
7. [Structure du projet](#️-structure-du-projet)
8. [Installation](#-installation)
9. [Tests réalisés](#-tests-réalisés)
10. [Licence](#-licence)
11. [Remerciements](#-remerciements)

---

## 📌 Description du projet

Aujourd'hui, de nombreuses ONG gèrent leurs bénéficiaires, leurs bénévoles, leurs dons et leurs activités avec des registres papier, des fichiers Excel dispersés et des échanges d'e-mails. Les informations se perdent, sont ressaisies, et les aides distribuées sont mal justifiées auprès des donateurs.

**PIGO** répond à ce problème : c'est une **plateforme web centralisée** qui regroupe toutes les données de l'ONG dans **une base MySQL unique** et donne à chaque utilisateur **un espace adapté à son rôle**.

La plateforme est organisée en **5 modules** :

| # | Module | Contenu |
|---|--------|---------|
| 1 | **Utilisateurs et sécurité** | Comptes, rôles, 41 droits d'accès, authentification |
| 2 | **Bénéficiaires et bénévoles** | Fiches, demandes d'aide, formations, participations |
| 3 | **Dons, paiements, ressources et aides** | Dons, paiements (simulés), reçus, stocks, distributions |
| 4 | **Projets et activités** | Planification, affectation des bénévoles, calendrier |
| 5 | **Tableau de bord** | Indicateurs et graphiques de pilotage |

> ℹ️ Le projet est un **prototype fonctionnant en local** (WampServer) avec des **données fictives** et des **paiements simulés**.

## 🎯 Objectifs

**Objectif général** : concevoir et développer une plateforme web centralisée et sécurisée permettant à une ONG d'optimiser la gestion de ses activités (bénéficiaires, bénévoles, dons, stocks et projets), tout en garantissant la **traçabilité des distributions d'aides** et la **fiabilité des rapports d'activité**.

**Objectifs spécifiques (méthode SMART)** :

1. 🔐 Sécuriser l'accès : authentification, rôles et droits testés.
2. 🤝 Gérer les bénéficiaires et les bénévoles : fiches, demandes d'aide, formations.
3. 🎁 Assurer la traçabilité : don → paiement → reçu → stock → distribution.
4. 📅 Planifier les projets et les activités : création, affectations, suivi des participants.
5. 📊 Piloter par un tableau de bord : chiffres clés et graphiques.
6. 🗂️ Piloter le projet : respect du délai (10 semaines), du coût, du périmètre et de la qualité.

## 👥 Présentation de l'équipe

| Membre | Rôle dans le projet |
|--------|--------------------|
| **Gouled Ahmed Omar** | Chef de projet |
| **Ahmed Guirreh Abdillahi** | Analyste fonctionnel, conception UI/UX |
| **Galado Houssein** | Responsable technique, développeur |
| **Fatouma Mohamed Ali** | Responsable des risques, de la qualité et des tests |

**Encadrant / sponsor** : Dr Moubarek Barre Hassan  
**Établissement** : Université de Djibouti — Faculté des Sciences, Licence 3 Informatique  
**Période** : 19 septembre – 28 novembre 2026 (10 semaines)

## ⚙️ Technologies utilisées

| Domaine | Technologie |
|---------|-------------|
| Langage serveur | **PHP 8.3** (architecture modulaire, sessions sécurisées) |
| Accès aux données | **PDO** avec requêtes préparées |
| Base de données | **MySQL** (base `pigo1`, 17 entités) + phpMyAdmin |
| Serveur local | **WampServer** (Apache) |
| Interface | **HTML5, CSS3, JavaScript** (sans framework), graphiques en **SVG** |
| Gestion de projet | WBS, PERT, Gantt, méthode hybride (prédictive + **Scrum**) |
| Versionnement | **Git / GitHub** |

## 🚀 Fonctionnalités

### 🔑 Fonctionnalités communes
- Connexion sécurisée (mots de passe hachés, sessions avec expiration, blocage après 5 échecs).
- Redirection automatique vers l'espace correspondant au rôle.
- Profil, paramètres du compte et notifications.

### 🛡️ Côté administrateur (et utilisateurs autorisés)
- **Tableau de bord** : statistiques, diagrammes circulaires, courbe des dons, barres des activités.
- **Utilisateurs et rôles** : création de rôles personnalisés (directeur, adjoint, comptable…), attribution aux utilisateurs, **41 permissions** à cocher ; chaque utilisateur ne voit et n'ouvre que ce que ses droits autorisent.
- **Bénéficiaires, bénévoles, donateurs** : fiches, recherche, filtres, activation/désactivation.
- **Demandes d'aide** : traitement et décision.
- **Dons, paiements et reçus** : enregistrement, **validation du don**, **confirmation du paiement**, émission du reçu numéroté.
- **Ressources et distributions** : stocks, catégories, mouvements, suivi des aides remises.
- **Projets et activités** : planification, calendrier, **approbation ou refus des demandes des bénévoles**, suivi des participants.
- **Formations** : programmation, inscriptions et présences.
- **Rapports** d'activité.

### 🙋 Côté client (espaces utilisateurs)

| Espace | Ce que l'utilisateur peut faire |
|--------|---------------------------------|
| **Bénéficiaire** | Déposer une demande d'aide, suivre son statut, consulter ses aides reçues, ses distributions et ses activités |
| **Bénévole** | Consulter les activités ouvertes, demander à y participer, suivre ses affectations, s'inscrire aux formations, consulter son historique et ses participations |
| **Donateur** | Effectuer un don financier ou matériel (paiement simulé), suivre ses dons et paiements, consulter et imprimer ses **reçus** |

## 🖼️ Aperçu de la plateforme

| Connexion | Accueil administrateur |
|:--:|:--:|
| <img src="docs/screenshots/login.png" width="420"> | <img src="docs/screenshots/accueil.png" width="420"> |

| Rôles et permissions | Gestion des dons |
|:--:|:--:|
| <img src="docs/screenshots/perm.png" width="420"> | <img src="docs/screenshots/dons.png" width="420"> |

| Espace donateur | Reçu de don |
|:--:|:--:|
| <img src="docs/screenshots/d_dash.png" width="420"> | <img src="docs/screenshots/recu.png" width="420"> |

| Espace bénéficiaire | Espace bénévole |
|:--:|:--:|
| <img src="docs/screenshots/b_dash.png" width="420"> | <img src="docs/screenshots/v_dash.png" width="420"> |

## 🗂️ Structure du projet

```text
PIGO/
├── index.php                 # Point d'entrée (redirige selon la session)
├── auth/                     # Connexion, déconnexion, choix de l'espace
├── config/
│   ├── app.php               # Constantes (BASE_URL, rôles, sessions)
│   ├── database.php          # Connexion MySQL (PDO)
│   └── menu.php              # Menus de chaque espace
├── core/
│   ├── auth.php              # Authentification, rôles, droits d'accès
│   ├── security.php          # CSRF, échappement, redirections
│   └── permission_helper.php
├── includes/                 # Gabarit commun (en-tête, menu latéral, pied de page)
├── admin/                    # Espace administrateur et utilisateurs autorisés
│   ├── accueil.php, index.php (tableau de bord)
│   ├── users/ (comptes, rôles, permissions)
│   ├── beneficiaires/  benevoles/  donateurs/  demandes_aide/
│   ├── dons/  paiements/  recus/
│   ├── ressources/  distributions/
│   ├── projets/  activites/  formations/  rapports/
├── beneficiary/              # Espace bénéficiaire
├── volunteer/                # Espace bénévole
├── donor/                    # Espace donateur
├── mon_compte/  parametres/  # Compte et préférences (tous les rôles)
├── assets/
│   ├── css/                  # Thème vert unique (pigo.css, layout.css, …)
│   ├── js/                   # Scripts de l'interface
│   └── img/                  # Logo et illustrations
├── database/pigo1.sql        # Script de la base de données
├── docs/                     # Documentation et captures d'écran
├── LICENSE
└── README.md
```

## 🔧 Installation

**Prérequis** : WampServer (Apache, **PHP 8.1 ou plus**, MySQL), un navigateur récent.

1. **Récupérer le projet**
   ```bash
   git clone https://github.com/<votre-compte>/PIGO.git
   ```
   puis copier le dossier `PIGO` dans `C:\wamp64\www\`.
2. **Créer la base de données** : ouvrir *phpMyAdmin*, créer une base `pigo1` (interclassement `utf8mb4_general_ci`), puis **importer** le fichier `database/pigo1.sql`.
3. **Configurer la connexion** dans `config/database.php` (hôte `localhost`, port `3306` — souvent `3307` pour MariaDB —, utilisateur `root`, mot de passe vide par défaut).
4. **Vérifier l'URL de base** dans `config/app.php` : `BASE_URL = '/PIGO'`.
5. **Lancer** WampServer, puis ouvrir : <http://localhost/PIGO/>

**Compte administrateur de démonstration** : `admin.test@pigo.local` / mot de passe : *voir le fichier `database/pigo1.sql` ou demander à l'équipe*.

## 🧪 Tests réalisés

Les tests suivent le plan de tests du dossier de gestion de projet (5 niveaux : unitaires, intégration, fonctionnels, sécurité et données, interface ; 12 cas de test représentatifs).

| Domaine | Scénario vérifié | Résultat attendu |
|---------|------------------|------------------|
| Authentification | Connexion avec bons / mauvais identifiants | Accès accordé / refusé avec message |
| Sécurité | Blocage après 5 échecs de connexion | Blocage temporaire de 60 s |
| Sécurité | Mots de passe en base | Hachés (`password_hash`), jamais lisibles |
| Droits d'accès | Un rôle personnalisé (ex. directeur) ouvre une page non autorisée | Accès refusé |
| Droits d'accès | Un bénéficiaire tente d'ouvrir l'espace d'un autre rôle | Accès refusé |
| Rôles | Création d'un rôle → attribution à un utilisateur → cases de droits | L'utilisateur voit uniquement les modules autorisés |
| Dons | Don donateur → paiement confirmé → don validé → reçu émis | Reçu numéroté visible dans « Mes reçus » |
| Demandes d'aide | Dépôt d'une demande par un bénéficiaire | Demande visible côté administration |
| Activités | Demande d'un bénévole → approbation par l'administrateur | Statut « Affecté » côté bénévole |
| Formulaires | Saisies invalides (montant négatif, champs vides) | Rejet avec message d'erreur |
| Interface | Navigation dans les 4 espaces | Parcours cohérent et menu adapté au rôle |

**Anomalies corrigées pendant les tests** : port 80 occupé (Apache), mot de passe de test enregistré en clair, quantité de stock négative après distribution, listes bénévoles vides (logique de dates remplacée par une logique de statuts).

## 📄 Licence

Ce projet est distribué sous licence **MIT** — voir le fichier [LICENSE](LICENSE).  
Projet réalisé dans un cadre pédagogique ; les données présentes dans la base sont **fictives**.

## 🙏 Remerciements

- **Dr Moubarek Barre Hassan**, sponsor et encadrant, pour ses conseils et son suivi tout au long du module Gestion de projet ;
- l'**Université de Djibouti — Faculté des Sciences** et le département d'Informatique ;
- les membres de l'équipe, pour leur engagement pendant les 10 semaines du projet ;
- la communauté open source (PHP, MySQL, WampServer) dont les outils ont rendu ce projet possible.
