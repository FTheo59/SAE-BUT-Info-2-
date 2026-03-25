DROP TABLE IF EXISTS Proof, ProofExamine, Absence, Matiere, Account, file, Student, Teacher cascade;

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
    comment      text,
    creationDate timestamp not null default now()
);


ALTER TABLE Proof
    ALTER COLUMN fileProof DROP NOT NULL;

ALTER TABLE Proof
    ALTER COLUMN comment DROP NOT NULL;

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


CREATE TABLE ProofExamine
(
    idProofExamine serial primary key,
    idProof        int references Proof (idProof),
    approved       boolean,
    blocked        boolean default false,
    date           timestamp,
    idAbs          int references Absence (idAbs)
);


--rollback DROP TABLE Account,Proof,ProofExamine,ListAbs,Matiere CASCADE;

CREATE TABLE Student
(
    IDE    text not null,
    idUser int references Account (idUser)
);

CREATE TABLE Teacher
(
    IDT    text not null,
    idUser int references Account (idUser)
);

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
INSERT INTO Student (IDE, idUser)
SELECT 'ETU-' || abs(idUser), iduser
FROM Account
WHERE role = 3;

INSERT INTO Teacher (IDT, idUser)
SELECT  'ENS-' || abs(idUser), iduser
FROM Account
WHERE role = 2;
--rollback DELETE FROM Student WHERE idUser IN (SELECT idUser FROM Account WHERE role = 3); DELETE FROM Teacher WHERE idUser IN (SELECT idUser FROM Account WHERE role = 2); DROP TABLE IF EXISTS Student, Teacher CASCADE;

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


--changeset Theo.Lagneau:7
--Matiere :
Insert into matiere
values (24289450, 'INFFIS4-ANGLAIS (T3BUTINFFI-R4.05)'),
       (68221984, 'INFFIS4-METHODES D’OPTIMISATION (T3BUTINFFI-R4.04)'),
       (29554182, 'INFFIS4-ARCHITECTURE LOGICIELLE (T3BUTINFFI-R4.01)'),
       (85848113, 'INFFIS3-CRYPTOGRAPHIE ET SECURITE (T3BUTINFFI-R3.09)'),
       (15144760, 'INFFIS3-SQL DANS UN LANGAGE DE PROGRAMMATION (T3BUTINFFI-R3.07)'),
       (20609832, 'INFFAS4-DEVELOPPEMENT POUR APPLICATIONS MOBILES (T3BUTINFFA-R4.A.11)'),
       (82765340, 'INFFIS4-DEVELOPPEMENT POUR APPLICATIONS MOBILES (T3BUTINFFI-R4.A.11)'),
       (54763323, 'INFFIS4-COMMUNICATION INTERNE (T3BUTINFFI-R4.06)'),
       (18571908, 'INFFAS4-DEVELOPPEMENT D’UNE APPLICATION (T3BUTINFFA-S4.A.01)'),
       (82647610, 'INFFAS4-COMPLEMENT WEB (T3BUTINFFA-R4.A.10)');


CREATE TABLE IF NOT EXISTS HistoriqueFichier
(
    idFichier  serial primary key,
    nomFichier text      not null,
    idUser     int references Account,
    dateImport timestamp not null default now()
);
--DROP TABLE historiquefichier;

SELECT a.email
FROM Absence ab
         JOIN Account a ON a.idUser = ab.idUser
WHERE ab.idAbs = :id
LIMIT 1;
SELECT account.lname, account.fname,
       proof.dateStart as dateS,
       proof.dateEnd as dateE,
       datereturn,
       proof.motif,
       proof.idProof as id
From absence join proof using (idproof)
             join account using (idUser)
where Proof.idProof is not null
