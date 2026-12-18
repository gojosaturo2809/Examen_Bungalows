# Journal de bord individuel

**Nom et prénom :** ANDRIANIRINA Anjara Nomen'Iavo Hasimanjaka
**Numéro étudiant :** ETU004359
**Binôme avec :** ANDRINIRINA Herimino (ETU004362)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 |  18/12 11h48 | 1 | Creation des methodes de validation des dates  | `206ffca` |Départ = arrivée : refus| |
| 1 |18/12 12h01 |1 |Donnees des tests sur la verification des dates  | `f79705b`| Capacités exactes, dépassement de capacité, capacité nulle| |
| 2 | 18/12 12h10|1 |Ajout de la verification des capacites du bungalow | `0a34c06`| Vanille 2 / 5 enfants : refus | |
| 3 |18/12 13h15 | 1|Ajout des nouvelles regles de R4 et refactorisation | `9751cd6`| enfants 3 sans adultes et sejour 1 an| |
| 4 |18/12 13h32 | 1| Test croises de disponibilite| `ab02ce0`| Changer les donnees de test unitaire dans test-dipsonibilite.php | |
| 5 |18/12 13h15 | 2|creation des tables saisons et les models ainsi le calcul de prix dans le devis| `cc3371a`| |il reste a integrer la disponibilite   |
| 6|18/12 14h14 | 2|donner des tests du devis sans encore de disponibilite| `80bc15a `| |il reste a integrer la disponibilite   |
| 7|18/12 15h15 | 2|integration de disponibilite| `ba3d128`| |  |
| 8|18/12 16:30 | 3|annulation avec penalite| `d6271b7`| | |
| 9|18/12 16:31 | 3|a vérification de disponibilité et l'enregistrement se font dans la même transaction,| `82c8d7f`| | |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | e153527| La vérification de disponibilité est correcte,| |
| 2 |b48451a | il manque des cas limites comme une réservation qui commence immédiatement après une autre.| |
| 3 |	b48451a | La fonctionnalité est complète, mais l intgegration dans le devis ne marche pas encore| |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
