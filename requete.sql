DROP SCHEMA public CASCADE;
CREATE SCHEMA public;


CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) NOT NULL UNIQUE
);

CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) NOT NULL
);

CREATE TABLE annees_scolaires(
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(20) NOT NULL UNIQUE  -- ex: '2025-2026'
);

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) NOT NULL UNIQUE
);

CREATE TABLE matieres(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE matiere_classe(
    id SERIAL PRIMARY KEY,
    classe_id INT REFERENCES classes(id) NOT NULL,
    matiere_id INT REFERENCES matieres(id) NOT NULL,
    UNIQUE(classe_id, matiere_id)
);

CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL
);

CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    eleve_id INT REFERENCES eleves(id) NOT NULL,
    classe_id INT REFERENCES classes(id) NOT NULL,
    annee_scolaire_id INT REFERENCES annees_scolaires(id) NOT NULL,
    UNIQUE(eleve_id, annee_scolaire_id)  -- un élève = une seule inscription par année
);

CREATE TABLE periodes(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) NOT NULL UNIQUE
);

CREATE TABLE evaluations(
    id SERIAL PRIMARY KEY,
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE NOT NULL,
    matiere_classe_id INT REFERENCES matiere_classe(id) NOT NULL,
    utilisateur_id INT REFERENCES utilisateurs(id) NOT NULL,
    periode_id INT REFERENCES periodes(id) NOT NULL,
    type_evaluation VARCHAR(20) NOT NULL CHECK (type_evaluation IN ('Devoir1', 'Devoir2', 'Composition')),
    note NUMERIC(4,2) NOT NULL CHECK (note BETWEEN 0 AND 20),
    UNIQUE(inscription_id, matiere_classe_id, periode_id, type_evaluation)
);

INSERT INTO roles (nom) VALUES ('Direction'), ('Enseignant');

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES
('Sall', 'Fatou', 'fatou.sall@alamal.sn', 'hash_a_remplacer', (SELECT id FROM roles WHERE nom = 'Direction')),
('Diouf', 'Cheikh', 'cheikh.diouf@alamal.sn', 'hash_a_remplacer', (SELECT id FROM roles WHERE nom = 'Enseignant'));

INSERT INTO annees_scolaires (libelle) VALUES ('2025-2026');

INSERT INTO classes (nom) VALUES
('4ème A'), ('4ème B'), ('3ème A');

INSERT INTO matieres (nom) VALUES
('Mathématiques'), ('Français'), ('Sciences Physiques'), ('SVT'), ('Anglais');

INSERT INTO matiere_classe (classe_id, matiere_id) VALUES
((SELECT id FROM classes WHERE nom = '4ème B'), (SELECT id FROM matieres WHERE nom = 'Mathématiques')),
((SELECT id FROM classes WHERE nom = '4ème B'), (SELECT id FROM matieres WHERE nom = 'Français'));

INSERT INTO eleves (matricule, nom, prenom) VALUES
('JE-26002', 'Fall', 'Moussa'),
('JE-26003', 'Ndiaye', 'Fatou'),
('JE-26004', 'Diallo', 'Ibrahima'),
('JE-26005', 'Sow', 'Khadija'),
('JE-26006', 'Faye', 'Ousmane');

INSERT INTO inscriptions (eleve_id, classe_id, annee_scolaire_id)
SELECT e.id, (SELECT id FROM classes WHERE nom = '4ème B'), (SELECT id FROM annees_scolaires WHERE libelle = '2025-2026')
FROM eleves e;

INSERT INTO periodes (nom) VALUES
('Trimestre 1'), ('Trimestre 2'), ('Trimestre 3');

INSERT INTO evaluations (inscription_id, matiere_classe_id, utilisateur_id, periode_id, type_evaluation, note)
SELECT
    i.id,
    (SELECT id FROM matiere_classe WHERE classe_id = (SELECT id FROM classes WHERE nom = '4ème B')
        AND matiere_id = (SELECT id FROM matieres WHERE nom = 'Mathématiques')),
    (SELECT id FROM utilisateurs WHERE email = 'cheikh.diouf@alamal.sn'),
    (SELECT id FROM periodes WHERE nom = 'Trimestre 2'),
    v.type_evaluation,
    v.note
FROM inscriptions i
JOIN eleves e ON i.eleve_id = e.id
JOIN (VALUES
    ('JE-26002', 'Devoir1', 15), ('JE-26002', 'Devoir2', 14), ('JE-26002', 'Composition', 16),
    ('JE-26003', 'Devoir1', 12), ('JE-26003', 'Devoir2', 13), ('JE-26003', 'Composition', 12),
    ('JE-26004', 'Devoir1', 17), ('JE-26004', 'Devoir2', 16), ('JE-26004', 'Composition', 18),
    ('JE-26005', 'Devoir1', 10), ('JE-26005', 'Devoir2', 11), ('JE-26005', 'Composition', 12),
    ('JE-26006', 'Devoir1', 14), ('JE-26006', 'Devoir2', 15), ('JE-26006', 'Composition', 15)
) AS v(matricule, type_evaluation, note) ON v.matricule = e.matricule;

SELECT 'roles' AS table_verifiee, count(*) FROM roles
UNION ALL SELECT 'utilisateurs', count(*) FROM utilisateurs
UNION ALL SELECT 'annees_scolaires', count(*) FROM annees_scolaires
UNION ALL SELECT 'classes', count(*) FROM classes
UNION ALL SELECT 'matieres', count(*) FROM matieres
UNION ALL SELECT 'matiere_classe', count(*) FROM matiere_classe
UNION ALL SELECT 'eleves', count(*) FROM eleves
UNION ALL SELECT 'inscriptions', count(*) FROM inscriptions
UNION ALL SELECT 'periodes', count(*) FROM periodes
UNION ALL SELECT 'evaluations', count(*) FROM evaluations;

SELECT
    e.matricule, e.nom, e.prenom,
    ROUND(AVG(ev.note), 2) AS moyenne
FROM evaluations ev
JOIN inscriptions i ON ev.inscription_id = i.id
JOIN eleves e ON i.eleve_id = e.id
GROUP BY e.matricule, e.nom, e.prenom
ORDER BY e.matricule;


SELECT id AS matiere_classe_id
FROM matiere_classe
WHERE classe_id = :classe_id
  AND matiere_id = :matiere_id;

  SELECT
    e.id AS eleve_id,
    e.matricule,
    e.nom,
    e.prenom,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0) AS devoir1,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0) AS devoir2,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0) AS composition,
    ROUND(COALESCE(AVG(ev.note), 0), 2) AS moyenne
FROM eleves e
JOIN inscriptions i
    ON i.eleve_id = e.id
    AND i.classe_id = :classe_id
LEFT JOIN evaluations ev
    ON ev.inscription_id = i.id
    AND ev.matiere_classe_id = :matiere_classe_id
    AND ev.periode_id = :periode_id
GROUP BY e.id, e.matricule, e.nom, e.prenom
ORDER BY e.nom, e.prenom;

SELECT
    ROUND(COALESCE(AVG(COALESCE(sous.moyenne_eleve, 0)), 0), 2) AS moyenne_classe
FROM (
    SELECT i.eleve_id, AVG(ev.note) AS moyenne_eleve
    FROM inscriptions i
    LEFT JOIN evaluations ev
        ON ev.inscription_id = i.id
        AND ev.matiere_classe_id = :matiere_classe_id
        AND ev.periode_id = :periode_id
    WHERE i.classe_id = :classe_id
    GROUP BY i.eleve_id
) AS sous;


SELECT
    ROUND(COALESCE(AVG(COALESCE(sous.moyenne_eleve, 0)), 0), 2) AS moyenne_classe
FROM (
    SELECT i.eleve_id, AVG(ev.note) AS moyenne_eleve
    FROM inscriptions i
    JOIN classes c ON i.classe_id = c.id
    LEFT JOIN evaluations ev
        ON ev.inscription_id = i.id
        AND ev.matiere_classe_id = (
            SELECT id FROM matiere_classe
            WHERE classe_id = c.id
              AND matiere_id = (SELECT id FROM matieres WHERE nom = 'Mathématiques')
        )
        AND ev.periode_id = (SELECT id FROM periodes WHERE nom = 'Trimestre 2')
    WHERE c.nom = '4ème B'
    GROUP BY i.eleve_id
) AS sous;

SELECT
    e.matricule,
    e.nom,
    e.prenom,
    m.nom AS matiere,
    p.nom AS periode,
    MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END) AS devoir1,
    MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END) AS devoir2,
    MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END) AS composition,
    ROUND(AVG(ev.note), 2) AS moyenne
FROM evaluations ev
JOIN inscriptions i ON ev.inscription_id = i.id
JOIN eleves e ON i.eleve_id = e.id
JOIN matiere_classe mc ON ev.matiere_classe_id = mc.id
JOIN matieres m ON mc.matiere_id = m.id
JOIN periodes p ON ev.periode_id = p.id
GROUP BY e.matricule, e.nom, e.prenom, m.nom, p.nom
ORDER BY e.matricule;



ALTER TABLE annees_scolaires ADD COLUMN active INT NOT NULL DEFAULT 0 CHECK (active IN (0,1));

UPDATE annees_scolaires SET active = 1 WHERE libelle = '2025-2026';

CREATE UNIQUE INDEX idx_une_seule_annee_active ON annees_scolaires (active) WHERE active = 1;

UPDATE utilisateurs
SET mot_de_passe = '$2b$12$Bf57sU46aEEgUuD6aAb/VuUiIChPSIaqeyeg3lnHKr.OkTOXwCFzW'
WHERE email IN ('fatou.sall@alamal.sn', 'cheikh.diouf@alamal.sn');
