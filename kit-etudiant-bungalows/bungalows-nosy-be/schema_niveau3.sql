CREATE TABLE type_penalite (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(30) NOT NULL UNIQUE,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE penalite_annulation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_type_penalite INTEGER NOT NULL,
    jours_min INTEGER,
    jours_max INTEGER,
    pourcentage DECIMAL(5,2) NOT NULL,

    FOREIGN KEY (id_type_penalite)
        REFERENCES type_penalite(id),

    CHECK (jours_min IS NULL OR jours_min >= 0),
    CHECK (jours_max IS NULL OR jours_max >= 0),
    CHECK (
        jours_min IS NULL
        OR jours_max IS NULL
        OR jours_min <= jours_max
    ),
    CHECK (pourcentage >= 0 AND pourcentage <= 100)
);