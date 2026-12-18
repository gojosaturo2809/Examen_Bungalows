INSERT INTO saison (nom, jour_debut, jour_fin, pourcentage) VALUES
('haute', '07-15', '09-15', 150),
('haute', '12-15', '01-05', 150),
('moyenne', '05-01', '07-14', 120),
('moyenne', '09-16', '11-30', 120),
('basse', '01-06', '04-30', 100),
('basse', '12-01', '12-14', 100);

INSERT INTO parametre (code, valeur)
VALUES ('MAJORATION_WEEKEND', 20);


INSERT INTO parametre (code, valeur) VALUES
('SEJOUR_MIN_NOEL', 5),
('SEJOUR_MIN_HAUTE_SAISON', 3),
('SEJOUR_MIN_NORMAL', 1);