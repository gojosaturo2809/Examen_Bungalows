CREATE TABLE saison (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(20) NOT NULL,
    jour_debut CHAR(5) NOT NULL,
    jour_fin CHAR(5) NOT NULL,
    pourcentage INTEGER NOT NULL
);
CREATE TABLE parametres(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(55) NOT NULL,
    valeur INTEGER NOT NULL
);


CREATE TABLE type_sejour_minimal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    libelle VARCHAR(50) NOT NULL
);
CREATE TABLE sejour_minimal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    jour_debut CHAR(5) NOT NULL,
    jour_fin CHAR(5) NOT NULL,
    nuits_minimales INTEGER NOT NULL,
    id_type INTEGER NOT NULL,
    FOREIGN KEY (id_type) REFERENCES type_sejour_minimal(id)
);