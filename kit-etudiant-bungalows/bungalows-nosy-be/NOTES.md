# Notes du binôme

**Binôme :** Hasimanjaka ANDRIANIRINA (A) et Prénom NOM (B)
**Groupe / classe :** P18 A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux périodes se chevauchent si :
début1 < fin2 ET fin1 > début2
Cette condition permet de détecter tous les chevauchements, tout en autorisant une arrivée le jour même du départ d'un autre client.
2. Dans un hôtel, un client peut quitter sa chambre le matin et un autre client peut arriver le même jour après le nettoyage. Il n'y a donc pas de chevauchement entre les deux séjours.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
