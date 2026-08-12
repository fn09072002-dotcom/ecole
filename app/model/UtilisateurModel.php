<?php
require_once dirname(__DIR__) . '/core/Database.php';

function getUtilisateurByEmail(string $email): ?array {
    $pdo = connexionDB();
    $sql = "SELECT u.*, r.nom AS role_nom
            FROM utilisateurs u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email";
    $result = executeQuery($pdo, $sql, [':email' => $email], true);
    return $result ?: null;
}
