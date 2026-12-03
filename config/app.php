<?php
declare(strict_types=1);

/**
 * PIGO — Paramètres généraux de l'application.
 * (La connexion à la base reste dans config/database.php.)
 */

const APP_NAME = 'PIGO';

// Chemin de l'application dans l'URL : http://localhost/PIGO/  =>  '/PIGO'
const BASE_URL = '/PIGO';

// ---- Sessions ----
const SESSION_NAME         = 'PIGO_SESSID'; // nom propre à PIGO (évite les conflits avec d'autres projets sur localhost)
const SESSION_IDLE_TIMEOUT = 1800;          // 30 min d'inactivité => déconnexion

// ---- Protection contre les tentatives répétées ----
const LOGIN_MAX_ATTEMPTS = 5;   // échecs autorisés
const LOGIN_LOCK_SECONDS = 60;  // durée du blocage ensuite

/**
 * Rôles reconnus : nom exact dans la table ROLE (colonne nom_role)
 * => dossier de l'espace + informations d'affichage.
 */
const ROLE_SPACES = [
    'ADMINISTRATEUR' => [
        'dossier'     => 'admin',
        'libelle'     => 'Administration',
        'icone'       => '🛡️',
        'description' => 'Gérer l\'ensemble des activités de l\'ONG',
    ],
    'BENEVOLE' => [
        'dossier'     => 'volunteer',
        'libelle'     => 'Espace bénévole',
        'icone'       => '🙋',
        'description' => 'Activités, formations et participations',
    ],
    'BENEFICIAIRE' => [
        'dossier'     => 'beneficiary',
        'libelle'     => 'Espace bénéficiaire',
        'icone'       => '🤝',
        'description' => 'Demandes d\'aide et distributions',
    ],
    'DONATEUR' => [
        'dossier'     => 'donor',
        'libelle'     => 'Espace donateur',
        'icone'       => '💜',
        'description' => 'Dons, paiements et reçus',
    ],
];

/**
 * Rôle « de base » (4 espaces dédiés) ou rôle personnalisé créé par l'administrateur
 * (directeur, adjoint, comptable…). Un rôle personnalisé travaille dans l'espace
 * Administration, limité aux droits cochés dans « Permissions ».
 */
function isStaffRole(string $role): bool
{
    return $role === 'ADMINISTRATEUR' || !isset(ROLE_SPACES[$role]);
}

/** Informations d'affichage de l'espace d'un rôle (de base ou personnalisé). */
function roleSpace(string $role): array
{
    if (isset(ROLE_SPACES[$role])) {
        return ROLE_SPACES[$role];
    }
    return [
        'dossier'     => 'admin',
        'libelle'     => 'Espace ' . roleLabel($role),
        'icone'       => '🧭',
        'description' => 'Accès à l\'administration selon vos droits',
    ];
}

/** « DIRECTEUR_ADJOINT » => « Directeur adjoint » */
function roleLabel(string $role): string
{
    return ucfirst(strtolower(str_replace('_', ' ', $role)));
}
