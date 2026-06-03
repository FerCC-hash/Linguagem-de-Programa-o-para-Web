CREATE TABLE filmes (
    id INTEGER NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(50) NOT NULL,
    /* D=Drama, F=Ficção, R=Romance, O=Outro */
    genero VARCHAR(1) NOT NULL,
    autor VARCHAR(50) NOT NULL,
    lancamento INTEGER NOT NULL,
    capa varchar(1000),
    CONSTRAINT pk_filmes PRIMARY KEY (id)
);