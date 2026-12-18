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

- `Bungalows\Fidelite` (R9) : calcule le pourcentage et le montant de fidélité, compte les séjours terminés et détecte la haute saison.
- `Bungalows\Remise` (R10) : choisit la remise la plus forte entre longue durée et fidélité, avec priorité à la longue durée en cas d'égalité.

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

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux périodes se chevauchent si :
début1 < fin2 ET fin1 > début2
Cette condition permet de détecter tous les chevauchements, tout en autorisant une arrivée le jour même du départ d'un autre client.
2. Dans un hôtel, un client peut quitter sa chambre le matin et un autre client peut arriver le même jour après le nettoyage. Il n'y a donc pas de chevauchement entre les deux séjours.
3. « Non applicable » (R9) signifie qu'aucune remise de fidélité n'est due, notamment si une nuit est en haute saison. « Non cumulable » (R10) signifie que plusieurs remises peuvent être calculées comme candidates, mais qu'elles ne s'additionnent pas. Si les remises R8 et R9 sont toutes deux applicables, on retient la plus forte et, en cas d'égalité, la remise de longue durée.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
