<?php
declare(strict_types=1);

/**
 * PIGO — Définition des menus de navigation, par rôle.
 * Fichier de DONNÉES uniquement (utilisé par includes/sidebar.php).
 *
 * Un élément :
 *   'key'   => identifiant unique (comparé à $activeMenu défini par la page)
 *   'label' => texte affiché
 *   'icon'  => nom d'une icône de includes/icons.php
 *   'url'   => chemin depuis BASE_URL, ou null si la page n'existe pas encore.
 * Un groupe possède 'children' (sous-éléments) au lieu de 'url'.
 *
 * Chaque 'url' correspond à une page existante ; 'url' => null = page non disponible.
 * (Pas d'entrée « Notifications » dans la v1 : fonctionnalité reportée.)
 */
return [

    // ------------------------------------------------------------
    'ADMINISTRATEUR' => [
        'role_label' => 'Administrateur',
        'caption'    => 'Administration',
        'items'      => [
            ['key' => 'accueil', 'label' => 'Accueil', 'icon' => 'home', 'url' => '/admin/accueil.php'],
            ['key' => 'dashboard', 'label' => 'Tableau de bord général', 'icon' => 'chart', 'url' => '/admin/index.php'],
            ['label' => 'Gestion des utilisateurs', 'icon' => 'users', 'children' => [
                ['key' => 'users.all',           'label' => 'Tous les utilisateurs', 'url' => '/admin/users/index.php'],
                ['key' => 'users.volunteers',    'label' => 'Bénévoles',             'url' => '/admin/benevoles/index.php'],
                ['key' => 'users.beneficiaries', 'label' => 'Bénéficiaires',         'url' => '/admin/beneficiaires/index.php'],
                ['key' => 'users.donors',        'label' => 'Donateurs',              'url' => '/admin/donateurs/index.php'],
                ['key' => 'users.roles',         'label' => 'Rôles',                  'url' => '/admin/roles/index.php'],
                ['key' => 'users.permissions',   'label' => 'Permissions',            'url' => '/admin/users/roles.php'],
            ]],
            ['key' => 'projects',      'label' => 'Projets',          'icon' => 'folder',   'url' => '/admin/projets/index.php'],
            ['key' => 'activities',    'label' => 'Activités',        'icon' => 'calendar', 'url' => '/admin/activites/index.php'],
            ['key' => 'help_requests', 'label' => 'Demandes d’aide', 'icon' => 'heart',    'url' => '/admin/demandes_aide/index.php'],
            ['key' => 'trainings',     'label' => 'Formations',       'icon' => 'graduation', 'url' => '/admin/formations/index.php'],
            ['label' => 'Dons', 'icon' => 'wallet', 'children' => [
                ['key' => 'donations.list',    'label' => 'Dons',      'url' => '/admin/dons/index.php'],
                ['key' => 'donations.payments', 'label' => 'Paiements', 'url' => '/admin/paiements/index.php'],
                ['key' => 'donations.receipts', 'label' => 'Reçus',     'url' => '/admin/recus/index.php'],
            ]],
            ['label' => 'Ressources', 'icon' => 'package', 'children' => [
                ['key' => 'resources.list',       'label' => 'Catalogue',           'url' => '/admin/ressources/index.php'],
                ['key' => 'resources.categories', 'label' => 'Catégories',         'url' => '/admin/ressources/categories.php'],
                ['key' => 'resources.movements',  'label' => 'Mouvements de stock','url' => '/admin/ressources/mouvements.php'],
                ['key' => 'resources.alerts',     'label' => 'Stock faible',       'url' => '/admin/ressources/alertes.php'],
                ['key' => 'resources.inventory',  'label' => 'Inventaire',         'url' => '/admin/ressources/inventaire.php'],
            ]],
            ['key' => 'distributions', 'label' => 'Distributions',          'icon' => 'gift',     'url' => '/admin/distributions/index.php'],
            ['key' => 'reports',       'label' => 'Rapports & statistiques', 'icon' => 'chart',    'url' => '/admin/rapports/index.php'],
            ['key' => 'settings',      'label' => 'Paramètres',             'icon' => 'settings', 'url' => '/parametres/index.php'],
            ['key' => 'account',       'label' => 'Mon compte',             'icon' => 'user',     'url' => '/mon_compte/index.php'],
        ],
    ],

    // ------------------------------------------------------------
    'BENEVOLE' => [
        'role_label' => 'Bénévole',
        'caption'    => 'Espace bénévole',
        'items'      => [
            ['key' => 'dashboard', 'label' => 'Mon tableau de bord', 'icon' => 'home', 'url' => '/volunteer/index.php'],
            ['key' => 'profile',   'label' => 'Mon profil',          'icon' => 'user', 'url' => '/volunteer/profil/index.php'],
            ['label' => 'Mes activités', 'icon' => 'calendar', 'children' => [
                ['key' => 'activities.available',   'label' => 'Activités disponibles', 'url' => '/volunteer/activites/disponibles.php'],
                ['key' => 'activities.assignments', 'label' => 'Mes affectations',      'url' => '/volunteer/activites/affectations.php'],
                ['key' => 'activities.history',     'label' => 'Historique',            'url' => '/volunteer/activites/historique.php'],
            ]],
            ['label' => 'Formations', 'icon' => 'graduation', 'children' => [
                ['key' => 'trainings.available', 'label' => 'Formations disponibles', 'url' => '/volunteer/formations/disponibles.php'],
                ['key' => 'trainings.mine',      'label' => 'Mes inscriptions',       'url' => '/volunteer/formations/mes_inscriptions.php'],
                ['key' => 'trainings.history',   'label' => 'Historique',             'url' => '/volunteer/formations/historique.php'],
            ]],
            ['key' => 'participations', 'label' => 'Mes participations', 'icon' => 'clipboard', 'url' => '/volunteer/participations/index.php'],
            ['key' => 'notifications', 'label' => 'Notifications', 'icon' => 'bell', 'url' => '/volunteer/notifications/index.php'],
            ['key' => 'settings',       'label' => 'Paramètres',         'icon' => 'settings',  'url' => '/volunteer/parametres/index.php'],
        ],
    ],

    // ------------------------------------------------------------
    'BENEFICIAIRE' => [
        'role_label' => 'Bénéficiaire',
        'caption'    => 'Espace bénéficiaire',
        'items'      => [
            ['key' => 'dashboard', 'label' => 'Mon tableau de bord', 'icon' => 'home', 'url' => '/beneficiary/index.php'],
            ['key' => 'profile',   'label' => 'Mon profil',          'icon' => 'user', 'url' => '/beneficiary/profil/index.php'],
            ['label' => 'Mes demandes d’aide', 'icon' => 'heart', 'children' => [
                ['key' => 'requests.new',     'label' => 'Nouvelle demande', 'url' => '/beneficiary/demandes/nouvelle.php'],
                ['key' => 'requests.mine',    'label' => 'Mes demandes',     'url' => '/beneficiary/demandes/index.php'],
                ['key' => 'requests.history', 'label' => 'Historique',       'url' => '/beneficiary/demandes/historique.php'],
            ]],
            ['label' => 'Mes distributions', 'icon' => 'gift', 'children' => [
                ['key' => 'distributions.planned',  'label' => 'Distributions prévues', 'url' => '/beneficiary/distributions/planned.php'],
                ['key' => 'distributions.received', 'label' => 'Aides reçues',          'url' => '/beneficiary/aides_recues/index.php'],
            ]],
            ['key' => 'activities', 'label' => 'Mes activités', 'icon' => 'calendar', 'url' => '/beneficiary/activites/index.php'],
            ['key' => 'notifications', 'label' => 'Notifications', 'icon' => 'bell', 'url' => '/beneficiary/notifications/index.php'],
            ['key' => 'settings',   'label' => 'Paramètres',    'icon' => 'settings', 'url' => '/beneficiary/parametres/index.php'],
        ],
    ],

    // ------------------------------------------------------------
    'DONATEUR' => [
        'role_label' => 'Donateur',
        'caption'    => 'Espace donateur',
        'items'      => [
            ['key' => 'dashboard', 'label' => 'Mon tableau de bord', 'icon' => 'home', 'url' => '/donor/index.php'],
            ['key' => 'profile',   'label' => 'Mon profil',          'icon' => 'user', 'url' => '/donor/profile.php'],
            ['label' => 'Mes dons', 'icon' => 'wallet', 'children' => [
                ['key' => 'donations.new',     'label' => 'Effectuer un don', 'url' => '/donor/don.php'],
                ['key' => 'donations.mine',    'label' => 'Mes dons',         'url' => '/donor/donations.php'],
                ['key' => 'donations.history', 'label' => 'Historique',       'url' => '/donor/history.php'],
            ]],
            ['key' => 'payments', 'label' => 'Mes paiements', 'icon' => 'card',     'url' => '/donor/payments.php'],
            ['key' => 'receipts', 'label' => 'Mes reçus',     'icon' => 'receipt',  'url' => '/donor/receipts.php'],
            ['key' => 'notifications', 'label' => 'Notifications', 'icon' => 'bell', 'url' => '/donor/notifications.php'],
            ['key' => 'settings', 'label' => 'Paramètres',    'icon' => 'settings', 'url' => '/donor/settings.php'],
        ],
    ],

];
