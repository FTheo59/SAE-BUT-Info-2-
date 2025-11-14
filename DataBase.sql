DROP TABLE IF EXISTS Proof, ProofExamine, Absence, Matiere, Account cascade;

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


INSERT INTO Student (idUser, email, fname, lname, role, password, IDE)
SELECT idUser, email, fname, lname, role, password, 'ETU-' || abs(idUser)
FROM Account
WHERE role = 3;

INSERT INTO Teacher (idUser, email, fname, lname, role, password, IDT)
SELECT idUser, email, fname, lname, role, password, 'ENS-' || abs(idUser)
FROM Account
WHERE role = 2;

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