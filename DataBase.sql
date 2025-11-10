DROP TABLE IF EXISTS  Proof, ProofExamine, Absence;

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
    idProof   serial primary key,
    dateStart timestamp not null,
    dateEnd   timestamp not null,
    motif     text      not null,
    fileProof text      not null,
    comment   text      not null,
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
    idMatiere int primary key,
    nomMatiere text not null
);



CREATE TABLE Absence
(
    dateStart timestamp not null,
    dateEnd   timestamp not null,
    idAbs      serial primary key,
    idUser     int references Account (idUser) not null,
    idProof    int references Proof (idProof),
    dateReturn timestamp,
    idMatiere int references Matiere,
    typeCours text not null,
    controle boolean not null
);
--rollback DROP TABLE Account,Proof,ProofExamine,ListAbs,Matiere CASCADE;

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


--rollback ALTER TABLE Account drop column password;

--changeset Theo.Lagneau/Matthis.Lustremant/Mirouan.Olivier:4

insert into proof (idProof, dateStart, dateEnd, motif, fileProof, comment)
values (1, '05/05/2025', '05/06/2025', 'Je ne sais pas', 'texte', 'approuve');
insert into proof (idProof, dateStart, dateEnd, motif, fileProof, comment)
values (4, '05/05/2025', '05/07/2025', 'Je ne sais pas', 'texte', 'approuve');
insert into proof (idProof, dateStart, dateEnd, motif, fileProof, comment)
values (5, '05/05/2025', '05/07/2025', 'Je ne sais pas', 'texte', 'approuve');
insert into proof (idProof, dateStart, dateEnd, motif, fileProof, comment)
values (6, '05/05/2025', '05/07/2025', 'Autre', 'texte', 'TestSansExamination');

insert into absence (dateStart, dateEnd, idUSer, idProof, dateReturn, class)
values ('05/05/2025', '05/06/2025',-4,  5, '05/07/2025','2nd class');
insert into absence (dateStart, dateEnd, idUSer, idProof, dateReturn, class)
values ('05/05/2025', '05/06/2025',-5,  1, '05/07/2025','2nd class');
insert into absence (dateStart, dateEnd, idUSer, idProof, dateReturn, class)
values ('05/05/2025', '05/06/2025',-6,  4, '05/07/2025','2nd class');
insert into absence (dateStart, dateEnd, idUSer, idProof, dateReturn, class)
values ('05/05/2025', '05/06/2025',-6,  null, '05/07/2025','2nd class');
insert into absence (dateStart, dateEnd, idUSer, idProof, dateReturn, class)
values ('05/05/2025', '05/06/2025',-6,  6, '05/07/2025','2nd class');

insert into ProofExamine(idProof, approved, blocked, date)
values (1,true,default,'05/07/2025 10:00');
insert into ProofExamine(idProof, approved, blocked, date)
values (4,false,default,'05/07/2025 10:00');
insert into ProofExamine(idProof, approved, blocked, date)
values (5,false,true,'05/07/2025 10:00');
insert into ProofExamine(idProof, approved, blocked, date)
values (4,false,default,'05/07/2025 11:00');
insert into ProofExamine(idProof, approved, blocked, date)
values (5,false,true,'05/07/2025 11:00');
--rollback delete from ProofExamine where idProof>0; delete from absence where idAbs>0; delete from Proof where idProof>0;


--changeset Matthis.Lustremant:5
ALTER TABLE absence
ADD CONSTRAINT unique_absence UNIQUE (idabs, datestart, dateend, iduser, idproof);
ALTER TABLE Proof
ADD CONSTRAINT unique_proof UNIQUE (datestart, dateend, motif, fileproof, comment)
--roolback ALTER TABLE absence DROP CONSTRAINT unique_absence; ALTER TABLE Proof DROP CONSTRAINT unique_proof;

--changeset Theo.Lagneau:6
-- Création des tables Student et Teacher héritant de Account + insertion des comptes correspondants

CREATE TABLE Student(
    IDE text not null
) INHERITS (Account);

CREATE TABLE Teacher(
    IDT text not null
) INHERITS (Account);

-- Étudiants (role = 3)
INSERT INTO Student (idUser, email, fname, lname, role, password, IDE)
SELECT idUser, email, fname, lname, role, password, 'ETU-' || abs(idUser)
FROM Account
WHERE role = 3;

-- Enseignants (role = 2)
INSERT INTO Teacher (idUser, email, fname, lname, role, password, IDT)
SELECT idUser, email, fname, lname, role, password, 'ENS-' || abs(idUser)
FROM Account
WHERE role = 2;

--rollback DELETE FROM Student WHERE idUser IN (SELECT idUser FROM Account WHERE role = 3); DELETE FROM Teacher WHERE idUser IN (SELECT idUser FROM Account WHERE role = 2); DROP TABLE IF EXISTS Student, Teacher CASCADE;

CREATE EXTENSION IF NOT EXISTS pg_trgm;

select * from absence where similarity('Lustremant', 'LUStrémÉment') > 0.32;



CREATE TABLE HistoriqueFichier (
    idFichier serial primary key,
    nomFichier text not null,
    idUser int references Account,
    dateImport timestamp not null default now()
);
--DROP TABLE historiquefichier;

Select idfichier, nomfichier, lname, fname, dateimport FROM historiquefichier Join account using(iduser) where iduser = :idUser