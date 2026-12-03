<?php
declare(strict_types=1);

/**
 * PIGO — Connexion centralisée à MySQL avec PDO.
 *
 * Usage dans une page :
 *     require_once __DIR__ . '/../config/database.php';
 *     $pdo = getPDO();
 */

// ---- Paramètres de connexion (adaptés à WampServer) ----
const DB_HOST    = 'localhost';
const DB_PORT    = 3306;        // MySQL = 3306 ; MariaDB sous Wamp = souvent 3307
const DB_NAME    = 'pigo1';
const DB_USER    = 'root';
const DB_PASS    = '';          // vide par défaut sous Wamp (local uniquement)
const DB_CHARSET = 'utf8mb4';

// Développement : true. Production : false (aucun détail d'erreur à l'écran).
const APP_DEBUG  = true;

/**
 * Retourne l'unique connexion PDO de la requête en cours.
 */
function getPDO(): PDO
{
    // "static" : la variable survit entre les appels => une seule connexion.
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs SQL = exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux associatifs
        PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Le détail technique va dans le journal d'erreurs PHP/Apache.
        error_log('[PIGO] Connexion BD impossible : ' . $e->getMessage());

        http_response_code(500);
        if (APP_DEBUG) {
            exit('Erreur de connexion à la base : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
        exit('Service temporairement indisponible.');
    }

    return $pdo;
}
