<?php
require_once dirname(__DIR__) . "/model/ClasseModel.php";
require_once dirname(__DIR__) . "/model/MatiereModel.php";
require_once dirname(__DIR__) . "/model/PeriodeModel.php";
require_once dirname(__DIR__) . "/model/NoteModel.php";
require_once dirname(__DIR__) . "/model/AnneeModel.php";

function afficherGrille(): void {
    $utilisateur = get_session('utilisateur');
    $anneeActive = getAnneeScolaireActive();

    $classes = get_all_classes();
    $matieres = get_all_matieres();
    $periodes = get_all_periodes();

    $classeId = isset($_GET['classe_id']) ? (int) $_GET['classe_id'] : 0;
    $matiereId = isset($_GET['matiere_id']) ? (int) $_GET['matiere_id'] : 0;
    $periodeId = isset($_GET['periode_id']) ? (int) $_GET['periode_id'] : 0;

    $eleves = [];
    $moyenneClasse = 0;
    $matiereClasseId = null;
    $erreur = null;

    if ($anneeActive === null) {
        $erreur = "Aucune année scolaire active n'est configurée. Contactez l'administration.";
    } elseif ($classeId > 0 && $matiereId > 0 && $periodeId > 0) {
        $matiereClasse = getMatiereClasse($classeId, $matiereId);

        if ($matiereClasse === null) {
            $erreur = "Cette matière n'est pas enseignée dans cette classe.";
        } else {
            $matiereClasseId = (int) $matiereClasse['matiere_classe_id'];
            $eleves = getGrilleNotes($classeId, $matiereClasseId, $periodeId, (int) $anneeActive['id']);
            $moyenneClasse = getMoyenneClasse($classeId, $matiereClasseId, $periodeId, (int) $anneeActive['id']);
        }
    }

    $message = get_session('flash_message');
    unset_session('flash_message');

    require_once dirname(__DIR__) . "/views/notes.html.php";
}

function enregistrerNotes(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /');
        exit;
    }

    $utilisateur = get_session('utilisateur');
    if ($utilisateur === null) {
        header('Location: /login');
        exit;
    }

    $classeId = (int) ($_POST['classe_id'] ?? 0);
    $matiereClasseId = (int) ($_POST['matiere_classe_id'] ?? 0);
    $periodeId = (int) ($_POST['periode_id'] ?? 0);

    $devoir1 = $_POST['devoir1'] ?? [];
    $devoir2 = $_POST['devoir2'] ?? [];
    $composition = $_POST['composition'] ?? [];

    if ($classeId > 0 && $matiereClasseId > 0 && $periodeId > 0) {
        foreach ($devoir1 as $inscriptionId => $valeur) {
            $inscriptionId = (int) $inscriptionId;

            if ($valeur !== '') {
                enregistrerNote($inscriptionId, $matiereClasseId, $utilisateur['id'], $periodeId, 'Devoir1', (float) $valeur);
            }
            if (isset($devoir2[$inscriptionId]) && $devoir2[$inscriptionId] !== '') {
                enregistrerNote($inscriptionId, $matiereClasseId, $utilisateur['id'], $periodeId, 'Devoir2', (float) $devoir2[$inscriptionId]);
            }
            if (isset($composition[$inscriptionId]) && $composition[$inscriptionId] !== '') {
                enregistrerNote($inscriptionId, $matiereClasseId, $utilisateur['id'], $periodeId, 'Composition', (float) $composition[$inscriptionId]);
            }
        }

        set_session('flash_message', 'Notes enregistrées avec succès.');
    }

    $pdo = connexionDB();
    $matiere = executeQuery($pdo, "SELECT matiere_id FROM matiere_classe WHERE id = :id", [':id' => $matiereClasseId], true);
    $matiereId = $matiere['matiere_id'] ?? 0;

    header("Location: /?classe_id={$classeId}&matiere_id={$matiereId}&periode_id={$periodeId}");
    exit;
}
