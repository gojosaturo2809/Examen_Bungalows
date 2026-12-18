# Notes du binôme

**Binôme :** Hasimanjaka ANDRIANIRINA (A) et ANDRIANIRINA Herimino (B)
**Groupe / classe :** P18 A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Bungalows\Fidelite` (R9) : calcule le pourcentage et le montant de fidélité, compte les séjours terminés et détecte la haute saison.
- `Bungalows\Remise` (R10) : choisit la remise la plus forte entre longue durée et fidélité, avec priorité à la longue durée en cas d'égalité.
- `Bungalows\Taxe` (R11) : calcule la taxe de séjour adulte de 2 000 Ar par nuit, plafonnée aux sept premières nuits.
- `Bungalows\Acompte` (R12) : calcule l'acompte depuis le net, la date du jour fournie et la date d'arrivée, avec seuil de sept jours et arrondi au millier.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |
| 2 | R9 | Courriel avec majuscules et espaces autour | Normaliser en minuscules et supprimer les espaces autour avant de compter; `  FALY@Exemple.MG ` identifie le même client que `faly@exemple.mg` | `tests/test-fidelite.php` — « email avec casse et espaces » |
| 3 | R9 | Départ égal à la date du jour simulée | Le séjour compte comme terminé car le départ est inclus (`depart <= jour`) | `tests/test-fidelite.php` — « départ le jour du jour simulé » |
| 4 | R9 | Une seule nuit du séjour est en haute saison | La remise de fidélité est désactivée dès qu’un coefficient par nuit vaut 150 | `tests/test-fidelite.php` — « séjour du 14 au 16 juillet » (`[100, 150]`) |
| 5 | R10 | Pourcentages des deux remises égaux | Retenir la remise de longue durée | `tests/test-remise.php` — « égalité à 10 % » et « égalité à 5 % » |
| 6 | R10 | Remises de longue durée et fidélité toutes deux candidates (exemple C) | Ne jamais cumuler : retenir 10 % longue durée et écarter 8 % fidélité | `tests/test-remise.php` — « exemple C » |
| 7 | R10 | Pourcentages des deux remises nuls | N'appliquer aucune remise (type « aucune », montant nul) | `tests/test-remise.php` — « aucune remise » |
| 8 | R11 | Taxe sur un séjour de 14 nuits (exemple F) | Ne taxer que les sept premières nuits : 2 adultes donnent 28 000 Ar | `tests/test-taxe.php` — « exemple F : 2 adultes, 14 nuits plafonnées » |
| 9 | R11 | Présence d'un enfant dans le séjour (exemple D) | Les enfants sont exonérés; seuls les 3 adultes comptent, soit 30 000 Ar pour 5 nuits | `tests/test-taxe.php` — « exemple D : 3 adultes, 5 nuits, enfant exonéré » |
| 10 | R12 | Arrivée dans moins de 7 jours ou dans exactement 7 jours | À 6 jours, demander le net entier; à 7 jours, demander 30 % arrondis au millier supérieur | `tests/test-acompte.php` — « écart de 6 jours, net entier » et « écart de 7 jours, 30 % arrondi » |
| 11 | R12 | Arrondi de l'acompte supérieur au net | Plafonner l'acompte au net; il ne peut jamais le dépasser | `tests/test-acompte.php` — « acompte plafonné au net de 1 000 » et « acompte arrondi puis plafonné au net de 3 » |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---:|---:|
| 28 jours et plus | 0 % | 0 % |
| De 14 à 27 jours | 0 % | 30 % |
| De 7 à 13 jours | 30 % | 70 % |
| De 4 à 6 jours | 70 % | 70 % |
| De 2 à 3 jours | 70 % | 100 % |
| De 0 à 1 jour | 100 % | 100 % |
| Après la date d'arrivée | 100 % | 100 % |
## Réponses aux questions

1. Deux périodes se chevauchent si :
début1 < fin2 ET fin1 > début2
Cette condition permet de détecter tous les chevauchements, tout en autorisant une arrivée le jour même du départ d'un autre client.
2. Dans un hôtel, un client peut quitter sa chambre le matin et un autre client peut arriver le même jour après le nettoyage. Il n'y a donc pas de chevauchement entre les deux séjours.
3. « Non applicable » (R9) signifie qu'aucune remise de fidélité n'est due, notamment si une nuit est en haute saison. « Non cumulable » (R10) signifie que plusieurs remises peuvent être calculées comme candidates, mais qu'elles ne s'additionnent pas. Si les remises R8 et R9 sont toutes deux applicables, on retient la plus forte et, en cas d'égalité, la remise de longue durée.
4. La taxe est de 2 000 Ar par adulte et par nuit, mais elle est plafonnée aux sept premières nuits. Pour 2 adultes et 14 nuits, elle vaut donc 2 000 × 2 × 7 = 28 000 Ar.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

![alt text](image.png)

![alt text](image-1.png)

![alt text](image-2.png)
