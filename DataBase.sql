CREATE TABLE User(
    idUser int primary key,
    email text not null,
    name text not null,
    surname text not null,
    role int not null
);

CREATE TABLE Proof(
    idProof int primary key,
    idUser int references User(idUser) not null,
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
    idUser int references User(idUser) not null,
    idProof int references Proof(idProof),
    datereturn date

)