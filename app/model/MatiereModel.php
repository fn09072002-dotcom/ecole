<?php
require_once dirname(__DIR__) . '/core/Database.php';

function get_all_matieres(): array {
    $pdo = connexionDB();
    return query($pdo, "SELECT * FROM matieres ORDER BY nom ASC");
}