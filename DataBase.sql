CREATE TABLE User(
    idUser int primary key,
    name text not null,
    surname text not null,
    role int not null
);

CREATE TABLE Proof(
    idProof int primary key,
    idUser int references User(idUser) not null ,
    date1 timestamp not null,
    date2 timestamp not null,
    class text,
    motif text not null,
    fileProof text not null,
    comment text not null
);