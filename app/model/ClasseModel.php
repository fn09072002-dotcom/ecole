<?php
require_once dirname(__DIR__) . '/core/Database.php';

function get_all_classes(): array {
    $pdo = connexionDB();
    return query($pdo, "SELECT * FROM classes ORDER BY nom ASC");
}