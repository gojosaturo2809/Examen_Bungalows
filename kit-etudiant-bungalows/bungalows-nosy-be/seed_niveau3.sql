INSERT INTO type_penalite (code, libelle) VALUES
('HORS_HAUTE_SAISON', 'Arrivée hors haute saison'),
('HAUTE_SAISON', 'Arrivée en haute saison');

INSERT INTO penalite_annulation
(id_type_penalite, jours_min, jours_max, pourcentage)
VALUES
((SELECT id FROM type_penalite WHERE code = 'HORS_HAUTE_SAISON'), 14, NULL, 0),
((SELECT id FROM type_penalite WHERE code = 'HORS_HAUTE_SAISON'), 7, 13, 30),
((SELECT id FROM type_penalite WHERE code = 'HORS_HAUTE_SAISON'), 2, 6, 70),
((SELECT id FROM type_penalite WHERE code = 'HORS_HAUTE_SAISON'), NULL, 1, 100);

INSERT INTO penalite_annulation
(id_type_penalite, jours_min, jours_max, pourcentage)
VALUES
((SELECT id FROM type_penalite WHERE code = 'HAUTE_SAISON'), 28, NULL, 0),
((SELECT id FROM type_penalite WHERE code = 'HAUTE_SAISON'), 14, 27, 30),
((SELECT id FROM type_penalite WHERE code = 'HAUTE_SAISON'), 4, 13, 70),
((SELECT id FROM type_penalite WHERE code = 'HAUTE_SAISON'), NULL, 3, 100);