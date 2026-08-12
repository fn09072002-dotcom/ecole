<?php

$Routes = [
    ['/', 'NotesController.php', 'afficherGrille'],
    ['/save', 'NotesController.php', 'enregistrerNotes'],
    ['/login', 'authController.php', 'login'],
    ['/logout', 'authController.php', 'logout'],
];

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Garde-fou : toute page sauf /login exige un utilisateur connecté
$routesPubliques = ['/login'];
if (!in_array($uri, $routesPubliques, true) && get_session('utilisateur') === null) {
    header('Location: /login');
    exit;
}

$routeFound = false;

foreach ($Routes as $route) {
    if ($route[0] === $uri) {
        $controllerFile = dirname(__DIR__) . '/controller/' . $route[1];
        $action = $route[2];

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (function_exists($action)) {
                $action();
                $routeFound = true;
                break;
            }
        }
    }
}

if (!$routeFound) {
    http_response_code(404);
    echo "<h1>404 - Page non trouvée</h1>";
}
