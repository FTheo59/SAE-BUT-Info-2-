DROP TABLE IF EXISTS  Proof, ProofExamine, Absence, Matiere, Account, file, Student, Teacher cascade ;

--changeset Theo.Lagneau:1
CREATE TABLE Account
(
    idUser serial primary key,
    email  text not null,
    fname  text not null,
    lname  text not null,
    role   int  not null
);
CREATE TABLE Proof
(
    idProof      serial primary key,
    dateStart    timestamp not null,
    dateEnd      timestamp not null,
    motif        text      not null,
    fileProof    text      not null,
    comment      text      not null,
    creationDate timestamp not null default now()
);


ALTER TABLE Proof
    ALTER COLUMN fileProof DROP NOT NULL;


CREATE TABLE ProofExamine
(
    idProofExamine serial primary key,
    idProof        int references Proof (idProof),
    approved       boolean,
    blocked        boolean default false,
    date           timestamp,
    comment        text
);

CREATE TABLE Matiere
(
    idMatiere  int primary key,
    nomMatiere text not null
);

CREATE TABLE Absence
(
    dateStart  timestamp                       not null,
    dateEnd    timestamp                       not null,
    idAbs      serial primary key,
    idUser     int references Account (idUser) not null,
    idProof    int references Proof (idProof),
    dateReturn timestamp,
    idMatiere  int references Matiere,
    typeCours  text                            not null,
    controle   boolean                         not null
);
--rollback DROP TABLE Account,Proof,ProofExamine,ListAbs,Matiere CASCADE;

CREATE TABLE Student
(
    IDE text not null
) INHERITS (Account);

CREATE TABLE Teacher
(
    IDT text not null
) INHERITS (Account);

-- Extension trigrammes pour similarity()
CREATE EXTENSION IF NOT EXISTS pg_trgm;

--changeset Theo.Lagneau:2
insert into Account (idUser, email, fname, lname, role)
values (-4, 'mirouan.olivier@uphf.fr', 'Mirouan', 'Olivier', 3),
       (-5, 'theo.lagneau@uphf.fr', 'Theo', 'Lagneau', 3),
       (-6, 'matthis.lustremant@uphf.fr', 'Matthis', 'Lustremant', 3),
       (-1, 'delphine.milice@uphf.fr', 'Delphine', 'Milice', 0),
       (-3, 'fabrice.messagen@uphf.fr', 'Fabrice', 'Messager', 2),
       (-2, 'christelle.roze@uphf.fr', 'Christelle', 'Roze', 1);
--rollback delete from Account where idUser<0;

--changeset Theo.Lagneau:3
ALTER TABLE Account
    add column password text;
UPDATE Account
set password = '$2y$10$n8ym02/4/NOYYX7jKsnl8.DlxjEF2bHNbA2GNQdwZs9ZjdWf2Ya/G'
where idUser < 0;
ALTER TABLE Account
    ALTER COLUMN password SET NOT NULL;



--changeset Theo.Lagneau:6
-- Création des tables Student et Teacher héritant de Account + insertion des comptes correspondants
INSERT INTO Student (idUser, email, fname, lname, role, password, IDE)
SELECT idUser, email, fname, lname, role, password, 'ETU-' || abs(idUser)
FROM Account
WHERE role = 3;

INSERT INTO Teacher (idUser, email, fname, lname, role, password, IDT)
SELECT idUser, email, fname, lname, role, password, 'ENS-' || abs(idUser)
FROM Account
WHERE role = 2;
--rollback DELETE FROM Student WHERE idUser IN (SELECT idUser FROM Account WHERE role = 3); DELETE FROM Teacher WHERE idUser IN (SELECT idUser FROM Account WHERE role = 2); DROP TABLE IF EXISTS Student, Teacher CASCADE;


INSERT INTO Matiere (idMatiere, nomMatiere)
VALUES (1, 'Probabilités'),
       (2, 'Analyse'),
       (3, 'Programmation'),
       (4, 'Bases de données'),
       (5, 'Anglais');


INSERT INTO Proof (idProof, dateStart, dateEnd, motif, fileProof, comment)
VALUES (1, '2025-05-01', '2025-05-03', 'Maladie', 'certif_medical.pdf', 'Approuvé'),
       (2, '2025-06-10', '2025-06-12', 'Rendez-vous administratif', 'rdv.pdf', 'À vérifier'),
       (3, '2025-07-05', '2025-07-06', 'Transport', 'billet_train.pdf', 'Refusé'),
       (4, '2025-09-15', '2025-09-16', 'Autre', 'aucun.pdf', 'En attente'),
       (5, '2025-10-02', '2025-10-04', 'Maladie', 'certif2.pdf', 'Approuvé'),
       (6, '2024-07-05', '2024-09-05', 'Autre', '', 'Approuvé'),
       (7, '2024-01-05', '2024-09-05', 'Autre', '', 'Approuvé');

INSERT INTO ProofExamine (idProof, approved, blocked, date, comment)
VALUES (1, true, false, '2025-05-04 09:00', 'Justificatif accepté'),
       (2, false, true, '2025-06-13 14:00', 'Document non valide'),
       (3, false, false, '2025-07-07 10:00', 'Absence non justifiée'),
       (4, null, false, '2025-09-17 11:00', 'En cours d’analyse'),
       (5, true, true, '2025-10-05 08:30', 'Accepté mais blocage administratif'),
       (6, true, false, '2024-09-05', 'Non valide'),
       (7, true, false, '2024-09-05', 'Non valide');


-- Mirouan
INSERT INTO Absence (dateStart, dateEnd, idUser, idProof, dateReturn, idMatiere, typeCours, controle)
VALUES ('2025-05-01', '2025-05-03', -4, 1, '2025-05-04', 1, 'TD', false),
       ('2025-09-15', '2025-09-16', -4, 4, '2025-09-17', 2, 'TP', false),
       ('2024-07-05', '2024-09-05', -4, 6, '2024-09-05', 1, 'TP', true),
       ('2024-05-05', '2024-09-05', -4, 7, '2024-09-05', 1, 'TD', true);

-- Theo
INSERT INTO Absence (dateStart, dateEnd, idUser, idProof, dateReturn, idMatiere, typeCours, controle)
VALUES ('2025-06-10', '2025-06-12', -5, 2, '2025-06-13', 3, 'CM', false),
       ('2025-10-02', '2025-10-04', -5, 5, '2025-10-05', 4, 'DS', true);

-- Matthis
INSERT INTO Absence (dateStart, dateEnd, idUser, idProof, dateReturn, idMatiere, typeCours, controle)
VALUES ('2025-07-05', '2025-07-06', -6, 3, '2025-07-07', 5, 'TD', false),
       ('2025-09-15', '2025-09-16', -6, NULL, '2025-09-17', 1, 'TP', false);

-- Vérifie qu’on a bien tout
SELECT 'Accounts', count(*)
FROM Account
UNION ALL
SELECT 'Students', count(*)
FROM Student
UNION ALL
SELECT 'Teachers', count(*)
FROM Teacher
UNION ALL
SELECT 'Matieres', count(*)
FROM Matiere
UNION ALL
SELECT 'Proofs', count(*)
FROM Proof
UNION ALL
SELECT 'Examinations', count(*)
FROM ProofExamine
UNION ALL
SELECT 'Absences', count(*)
FROM Absence;

--changeset Matthis.Lustremant:5
ALTER TABLE absence
ADD CONSTRAINT unique_absence UNIQUE (idabs, datestart, dateend, iduser, idproof);
ALTER TABLE Proof
ADD CONSTRAINT unique_proof UNIQUE (datestart, dateend, motif, fileproof, comment);
--roolback ALTER TABLE absence DROP CONSTRAINT unique_absence; ALTER TABLE Proof DROP CONSTRAINT unique_proof;


CREATE EXTENSION IF NOT EXISTS pg_trgm;

select * from absence where similarity('Lustremant', 'LUStrémÉment') > 0.32;

--changeset Theo.Lagneau:7
--Matiere :
Insert into matiere values
(24289450, 'INFFIS4-ANGLAIS (T3BUTINFFI-R4.05)'),
(68221984, 'INFFIS4-METHODES D’OPTIMISATION (T3BUTINFFI-R4.04)'),
(29554182, 'INFFIS4-ARCHITECTURE LOGICIELLE (T3BUTINFFI-R4.01)'),
(85848113, 'INFFIS3-CRYPTOGRAPHIE ET SECURITE (T3BUTINFFI-R3.09)'),
(15144760, 'INFFIS3-SQL DANS UN LANGAGE DE PROGRAMMATION (T3BUTINFFI-R3.07)'),
(20609832, 'INFFAS4-DEVELOPPEMENT POUR APPLICATIONS MOBILES (T3BUTINFFA-R4.A.11)'),
(82765340, 'INFFIS4-DEVELOPPEMENT POUR APPLICATIONS MOBILES (T3BUTINFFI-R4.A.11)'),
(54763323, 'INFFIS4-COMMUNICATION INTERNE (T3BUTINFFI-R4.06)'),
(18571908, 'INFFAS4-DEVELOPPEMENT D’UNE APPLICATION (T3BUTINFFA-S4.A.01)'),
(82647610, 'INFFAS4-COMPLEMENT WEB (T3BUTINFFA-R4.A.10)');

-- Absences de test
INSERT INTO Absence (datestart, dateend, idUser, idMatiere, typecours, controle)
VALUES
-- 1h30 → INFFIS4-ANGLAIS, début 08:00 → 09:30
('2025-11-10 08:00:00','2025-11-10 09:30:00', -6, 24289450, 'CM', false),
-- 3h → INFFIS4-METHODES D’OPTIMISATION, début 09:30 → 12:30
('2025-11-13 09:30:00','2025-11-13 12:30:00', -6, 68221984, 'TD', false),
-- 1h30 → INFFIS4-ARCHITECTURE LOGICIELLE, début 11:00 → 12:30 (pas 3h car pause)
('2025-11-10 11:00:00','2025-11-10 12:30:00', -6, 29554182, 'CM', true),
-- 4h30 → INFFIS3-CRYPTOGRAPHIE ET SECURITE, début 08:00 → 12:30 (jeudi ou vendredi)
('2025-11-07 09:30:00','2025-11-07 12:30:00', -6, 85848113, 'TP', false),
-- 1h30 → INFFIS3-SQL DANS UN LANGAGE DE PROGRAMMATION, début 14:00 → 15:30
('2025-11-12 14:00:00','2025-11-12 15:30:00', -6, 15144760, 'TD', false),
-- 3h → INFFAS4-DEVELOPPEMENT POUR APPLICATIONS MOBILES, début 15:30 → 18:30 (cas exceptionnel)
('2025-11-11 15:30:00','2025-11-11 18:30:00', -6, 20609832, 'DS', false);



CREATE TABLE HistoriqueFichier (
    idFichier serial primary key,
    nomFichier text not null,
    idUser int references Account,
    dateImport timestamp not null default now()
);
--DROP TABLE historiquefichier;

Select idfichier, nomfichier, lname, fname, dateimport FROM historiquefichier Join account using(iduser) where iduser = :idUser

