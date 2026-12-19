# Notes du binôme

Binôme : Hasimanjaka ANDRIANIRINA (A) et ANDRIANIRINA Herimino (B)
Groupe / classe : P18 A

1. Répartition du travail

Niveau| Personne A| Personne B
1| Validation de la demande (R1, R3, R4)| Disponibilité (R2)
2| Saisons, week-end, séjour minimal (R5 à R7)| Remises, taxe, acompte (R8 à R12)
3| Annulation (R13, R14)| Réservation sûre (R9, R15)

2. Architecture choisie

Classes créées dans "src/" et rôle de chacune.

- "Bungalows\Base" : ouvre et configure la connexion à la base de données SQLite avec PDO.
- "Bungalows\Dates" : centralise les opérations sur les dates : validation, calcul d'écart en jours, ajout de jours et génération des nuits d'un séjour.
- "Bungalows\Bungalow" : gère l'accès aux données des bungalows, notamment leur consultation.
- "Bungalows\Saison" : détermine la saison et le coefficient tarifaire applicable à chaque nuit.
- "Bungalows\Parametre" : récupère les paramètres configurables en base de données, notamment la majoration du week-end.
- "Bungalows\TypeSejourMinimal" : représente et permet de récupérer les types de séjour minimal définis en base de données.
- "Bungalows\SejourMinimal" : détermine la durée minimale du séjour selon les périodes concernées.
- "Bungalows\Disponibilite" : vérifie la disponibilité d'un bungalow en recherchant les chevauchements avec les réservations et les périodes de fermeture.
- "Bungalows\Devis" : contrôle les règles de validation de la demande et calcule le détail du devis, notamment les tarifs selon les saisons et les week-ends.
- "Bungalows\Fidelite" (R9) : calcule le pourcentage et le montant de fidélité, compte les séjours terminés et détecte la haute saison.
- "Bungalows\Remise" (R10) : choisit la remise la plus forte entre longue durée et fidélité, avec priorité à la longue durée en cas d'égalité.
- "Bungalows\Taxe" (R11) : calcule la taxe de séjour adulte de 2 000 Ar par nuit, plafonnée aux sept premières nuits.
- "Bungalows\Acompte" (R12) : calcule l'acompte depuis le net, la date du jour fournie et la date d'arrivée, avec seuil de sept jours et arrondi au millier.
- "Bungalows\PenaliteAnnulation" : récupère dans la base de données le pourcentage de pénalité correspondant à la saison et au nombre de jours avant l'arrivée.
- "Bungalows\Annulation" : calcule la pénalité, le remboursement et le reste dû selon les règles d'annulation.
- "Bungalows\Reservation" : gère la création, la consultation et l'annulation des réservations, en sécurisant les opérations sensibles avec des transactions SQL.

3. Cas limites repérés

N°| Exigence| Cas limite| Décision prise| Comment vérifier
1| R1| Date de départ égale ou antérieure à la date d'arrivée| Refuser la demande, car un séjour doit comporter au moins une nuit.| Tester une arrivée et un départ identiques, puis un départ antérieur.
2| R9| Courriel avec majuscules et espaces autour| Normaliser en minuscules et supprimer les espaces autour avant de compter ; " FALY@Exemple.MG" identifie le même client que "faly@exemple.mg".| "tests/test-fidelite.php" — « email avec casse et espaces »
3| R9| Départ égal à la date du jour simulée| Le séjour compte comme terminé car le départ est inclus ("depart <= jour").| "tests/test-fidelite.php" — « départ le jour du jour simulé »
4| R9| Une seule nuit du séjour est en haute saison| La remise de fidélité est désactivée dès qu'un coefficient par nuit vaut 150.| "tests/test-fidelite.php" — « séjour du 14 au 16 juillet » ("[100, 150]")
5| R10| Pourcentages des deux remises égaux| Retenir la remise de longue durée.| "tests/test-remise.php" — « égalité à 10 % » et « égalité à 5 % »
6| R10| Remises de longue durée et fidélité toutes deux candidates (exemple C)| Ne jamais cumuler : retenir 10 % longue durée et écarter 8 % fidélité.| "tests/test-remise.php" — « exemple C »
7| R10| Pourcentages des deux remises nuls| N'appliquer aucune remise (type « aucune », montant nul).| "tests/test-remise.php" — « aucune remise »
8| R11| Taxe sur un séjour de 14 nuits (exemple F)| Ne taxer que les sept premières nuits : 2 adultes donnent 28 000 Ar.| "tests/test-taxe.php" — « exemple F : 2 adultes, 14 nuits plafonnées »
9| R11| Présence d'un enfant dans le séjour (exemple D)| Les enfants sont exonérés ; seuls les 3 adultes comptent, soit 30 000 Ar pour 5 nuits.| "tests/test-taxe.php" — « exemple D : 3 adultes, 5 nuits, enfant exonéré »
10| R12| Arrivée dans moins de 7 jours ou dans exactement 7 jours| À 6 jours, demander le net entier ; à 7 jours, demander 30 % arrondis au millier supérieur.| "tests/test-acompte.php" — « écart de 6 jours, net entier » et « écart de 7 jours, 30 % arrondi »
11| R12| Arrondi de l'acompte supérieur au net| Plafonner l'acompte au net ; il ne peut jamais le dépasser.| "tests/test-acompte.php" — « acompte plafonné au net de 1 000 » et « acompte arrondi puis plafonné au net de 3 »

4. Table de décision de l'annulation

Jours avant l'arrivée| Hors haute saison| Haute saison
28 jours et plus| 0 %| 0 %
De 14 à 27 jours| 0 %| 30 %
De 7 à 13 jours| 30 %| 70 %
De 4 à 6 jours| 70 %| 70 %
De 2 à 3 jours| 70 %| 100 %
De 0 à 1 jour| 100 %| 100 %
Après la date d'arrivée| 100 %| 100 %

5. Réponses aux questions

1. Comment déterminer si deux périodes se chevauchent ?

Deux périodes se chevauchent si :

"début1 < fin2 ET fin1 > début2"

Cette condition permet de détecter tous les chevauchements, tout en autorisant une arrivée le jour même du départ d'un autre client.

2. Pourquoi autoriser une arrivée le jour du départ d'un autre client ?

Dans un hôtel, un client peut quitter sa chambre le matin et un autre client peut arriver le même jour après le nettoyage. Il n'y a donc pas de chevauchement entre les deux séjours.

3. Quelle est la différence entre « non applicable » et « non cumulable » ?

« Non applicable » (R9) signifie qu'aucune remise de fidélité n'est due, notamment si une nuit est en haute saison.

« Non cumulable » (R10) signifie que plusieurs remises peuvent être calculées comme candidates, mais qu'elles ne s'additionnent pas. Si les remises R8 et R9 sont toutes deux applicables, on retient la plus forte et, en cas d'égalité, la remise de longue durée.

4. Comment calculer la taxe de séjour ?

La taxe est de 2 000 Ar par adulte et par nuit, mais elle est plafonnée aux sept premières nuits.

Pour 2 adultes et 14 nuits :

"2 000 × 2 × 7 = 28 000 Ar"

La taxe totale est donc de 28 000 Ar.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.


N°| Symptôme| Cause| Correction
1| Une date invalide était acceptée.| "createFromFormat()" pouvait normaliser certaines dates incorrectes.| Comparer la date reconstituée avec la chaîne initiale pour garantir sa validité.
2| Deux réservations consécutives étaient considérées comme incompatibles.| La condition de chevauchement incluait les dates de départ et d'arrivée.| Utiliser des intervalles semi-ouverts : "arrivee < depart_existant AND depart > arrivee_existant".
3| Un séjour était refusé alors que sa durée minimale était respectée.| La vérification ne prenait pas correctement en compte toutes les nuits du séjour.| Parcourir chaque nuit pour déterminer la durée minimale applicable.
4| Une remise de fidélité était accordée malgré une nuit en haute saison.| Seule la saison de la date d'arrivée était vérifiée.| Examiner chaque nuit du séjour et désactiver la remise dès qu'une nuit présente un coefficient de 150 %.
5| Le calcul de la pénalité était correct, mais la réservation restait "CONFIRMEE".| La classe "Annulation" calculait les montants sans modifier la réservation.| Effectuer la mise à jour du statut et des montants dans "Reservation::annuler()" avec une transaction SQL.

![alt text](image.png)

![alt text](image-1.png)

![alt text](image-2.png)
