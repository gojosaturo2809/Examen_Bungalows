CREATE TABLE saison (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(20) NOT NULL,
    jour_debut CHAR(5) NOT NULL,
    jour_fin CHAR(5) NOT NULL,
    pourcentage INTEGER NOT NULL
);