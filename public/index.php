<?php

// Garde-fou : laisse passer les fichiers statiques (css, js, images)
// sans les faire passer par le routeur
if (php_sapi_name() === 'cli-server') {
    $filePath = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($filePath !== __DIR__ . '/index.php' && is_file($filePath)) {
        return false;
    }
}

require_once dirname(__DIR__) . "/app/core/SessionManager.php";
init_session();
require_once dirname(__DIR__) . "/app/core/Database.php";
require_once dirname(__DIR__) . "/app/core/Router.php";