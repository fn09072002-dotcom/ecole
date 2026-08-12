<?php
require_once dirname(__DIR__) . "/model/UtilisateurModel.php";

function login(): void {
    $erreur = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['password'] ?? '';

        $utilisateur = $email !== '' ? getUtilisateurByEmail($email) : null;

        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            set_session('utilisateur', [
                'id' => (int) $utilisateur['id'],
                'nom' => $utilisateur['nom'],
                'prenom' => $utilisateur['prenom'],
                'email' => $utilisateur['email'],
                'role' => $utilisateur['role_nom']
            ]);
            header('Location: /');
            exit;
        }

        $erreur = "Email ou mot de passe incorrect.";
    }

    require_once dirname(__DIR__) . "/views/auth.html.php";
}

function logout(): void {
    destroy_session();
    header('Location: /login');
    exit;
}
