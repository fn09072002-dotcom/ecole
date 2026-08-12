<?php
require_once dirname(__DIR__) . '/core/Database.php';

function getMatiereClasse(int $classeId, int $matiereId): ?array {
    $pdo = connexionDB();
    $sql = "SELECT id AS matiere_classe_id FROM matiere_classe
            WHERE classe_id = :classe_id AND matiere_id = :matiere_id";
    $result = executeQuery($pdo, $sql, [':classe_id' => $classeId, ':matiere_id' => $matiereId], true);
    return $result ?: null;
}

function getGrilleNotes(int $classeId, int $matiereClasseId, int $periodeId, int $anneeScolaireId): array {
    $pdo = connexionDB();
    $sql = "SELECT
                e.id AS eleve_id, e.matricule, e.nom, e.prenom, i.id AS inscription_id,
                COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0) AS devoir1,
                COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0) AS devoir2,
                COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0) AS composition,
                ROUND(COALESCE(AVG(ev.note), 0), 2) AS moyenne
            FROM eleves e
            JOIN inscriptions i
                ON i.eleve_id = e.id
                AND i.classe_id = :classe_id
                AND i.annee_scolaire_id = :annee_scolaire_id
            LEFT JOIN evaluations ev
                ON ev.inscription_id = i.id
                AND ev.matiere_classe_id = :matiere_classe_id
                AND ev.periode_id = :periode_id
            GROUP BY e.id, e.matricule, e.nom, e.prenom, i.id
            ORDER BY e.nom, e.prenom";

    return executeQuery($pdo, $sql, [
        ':classe_id' => $classeId,
        ':matiere_classe_id' => $matiereClasseId,
        ':periode_id' => $periodeId,
        ':annee_scolaire_id' => $anneeScolaireId
    ]);
}

function getMoyenneClasse(int $classeId, int $matiereClasseId, int $periodeId, int $anneeScolaireId): float {
    $pdo = connexionDB();
    $sql = "SELECT ROUND(COALESCE(AVG(COALESCE(sous.moyenne_eleve, 0)), 0), 2) AS moyenne_classe
            FROM (
                SELECT i.eleve_id, AVG(ev.note) AS moyenne_eleve
                FROM inscriptions i
                LEFT JOIN evaluations ev
                    ON ev.inscription_id = i.id
                    AND ev.matiere_classe_id = :matiere_classe_id
                    AND ev.periode_id = :periode_id
                WHERE i.classe_id = :classe_id
                  AND i.annee_scolaire_id = :annee_scolaire_id
                GROUP BY i.eleve_id
            ) AS sous";

    $result = executeQuery($pdo, $sql, [
        ':classe_id' => $classeId,
        ':matiere_classe_id' => $matiereClasseId,
        ':periode_id' => $periodeId,
        ':annee_scolaire_id' => $anneeScolaireId
    ], true);

    return (float) ($result['moyenne_classe'] ?? 0);
}

function enregistrerNote(int $inscriptionId, int $matiereClasseId, int $utilisateurId, int $periodeId, string $typeEvaluation, float $note): void {
    $pdo = connexionDB();
    $sql = "INSERT INTO evaluations (inscription_id, matiere_classe_id, utilisateur_id, periode_id, type_evaluation, note)
            VALUES (:inscription_id, :matiere_classe_id, :utilisateur_id, :periode_id, :type_evaluation, :note)
            ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation)
            DO UPDATE SET note = EXCLUDED.note, utilisateur_id = EXCLUDED.utilisateur_id";

    executeUpdate($pdo, $sql, [
        ':inscription_id' => $inscriptionId,
        ':matiere_classe_id' => $matiereClasseId,
        ':utilisateur_id' => $utilisateurId,
        ':periode_id' => $periodeId,
        ':type_evaluation' => $typeEvaluation,
        ':note' => $note
    ]);
}

function calculerAppreciation(float $moyenne): string {
    if ($moyenne >= 16) return 'Très bien';
    if ($moyenne >= 14) return 'Bien';
    if ($moyenne >= 12) return 'Assez bien';
    if ($moyenne >= 10) return 'Passable';
    return 'Insuffisant';
}
