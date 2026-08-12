<?php
require_once dirname(__DIR__) . '/core/Database.php';

function get_all_periodes(): array {
    $pdo = connexionDB();
    return query($pdo, "SELECT * FROM periodes ORDER BY id ASC");
}