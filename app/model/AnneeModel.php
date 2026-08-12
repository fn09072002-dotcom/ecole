<?php
require_once dirname(__DIR__) . '/core/Database.php';

function getAnneeScolaireActive(): ?array {
    $pdo = connexionDB();
    $sql = "SELECT * FROM annees_scolaires WHERE active = 1 LIMIT 1";
    $result = executeQuery($pdo, $sql, [], true);
    return $result ?: null;
}
