<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/auth.php';

$role = 'BENEFICIAIRE';
requireRole($role);

require __DIR__ . '/../includes/placeholder_espace.php';
