--changeset Theo.Lagneau:1
CREATE TABLE Account(
                        idUser serial primary key,
                        email text not null,
                        fname text not null,
                        lname text not null,
                        role int not null
);
CREATE TABLE Proof(
                      idProof serial primary key,
                      idUser int references Account(idUser) not null,
                      dateStart timestamp not null,
                      dateEnd timestamp not null,
                      class text,
                      motif text not null,
                      fileProof text not null,
                      comment text not null
);
CREATE TABLE ProofExamine(
                             idProofExamine serial primary key,
                             idProof int references Proof(idProof),
                             approved boolean,
                             blocked boolean default false,
                             date date
);
CREATE TABLE ListAbs(
                        idAbs serial primary key,
                        idUser int references Account(idUser) not null,
                        idProof int references Proof(idProof),
                        datereturn date
);
--rollback DROP TABLE Account,Proof,ProofExamine,ListAbs;

--changeset Theo.Lagneau:2
insert into Account (idUser,email, fname, lname, role)
values (-4,'mirouan.olivier@uphf.fr','Miroaun','Olivier',3),
       (-1,'delphine.milice@uphf.fr','Delphine','Milice',0),
       (-3,'fabrice.messagen@uphf.fr','Fabrice','Messager',2),
       (-2,'christelle.roze@uphf.fr','Christelle','Roze',1);
--rollback delete from Account where idUser<0;

--changeset Theo.Lagneau:3
ALTER TABLE Account add column password text;
UPDATE Account set password = '$2y$10$3TXh.ZwstRFlvcYWPx199.tCkmpoh8OrCCv/IbPuvdNJPgoOW7QvO' where idUser<0;
ALTER TABLE Account ALTER COLUMN password SET NOT NULL;
--rollback ALTER TABLE Account drop column password;
