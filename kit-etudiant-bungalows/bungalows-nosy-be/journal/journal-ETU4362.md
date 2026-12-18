# Journal de bord individuel

**Nom et prénom :** ANDRINIRINA Herimino
**Numéro étudiant :** ETU4362
**Binôme avec :** ANDRIANIRINA Anjara Nomen'Iavo Hasimanjaka (ETU4359)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 12h17 | 1 | Ajout du contrôle de disponibilité (R2) | `e153527`| vérification de la detection des réservations qui se chevauche |Création de la classe de disponibilité |
| 1 | 18/12 12h30 | 1 | Ajout des tests de disponibilité | `b48451a` |Tests Ylang occupé, Ylang disponible et fermeture de Vanille | |
| 2 | 18/12/12h 54 | 1 | reponse question | `bb1c2a9` | | |
| 3 | 18/12/2026, heure non relevée | 1 | Réunion du comptage des conflits réservations/fermetures en une requête SQL et raccordement de R2 à `POST /devis` | à renseigner après commit | Tests `test-disponibilite.php` et `test-niveau1.php` (PASS) | Vérifications locales; aucun push |
| 4 | 18/12/2026, heure non relevée | 1 | Correction des tests R1/R2/R3/R4 et du rendu « demande acceptable » | à renseigner après commit | 13 scénarios Niveau 1 et 7 scénarios R2 (PASS); `test-devis.php` (PASS) | Vérification de syntaxe PHP; test HTTP non exécuté |
| 5 | 18/12/2026 15h37 EAT | 2 | Ajout du pourcentage de fidélité (R9) | `6b9335e` | 0, 1, 2, 4, 5 et 6 séjours terminés; 5 séjours en haute saison; montants pour 8 %, 5 % et arrondi | Test dédié `tests/test-fidelite.php` : 10 cas PASS |
| 6 | 18/12/2026 15h43 EAT | 2 | Ajout du comptage des séjours terminés pour R9 | `5c0bc27` | Faly 5, Rakoto 2, Rasoa 0, inconnu 0; email en majuscules/espaces; réservation annulée ignorée; départ égal au jour compté | `php tests/test-fidelite.php` : tous les cas PASS; date simulée `2026-12-18`; séjour futur de Rakoto exclu |
| 7 | 18/12/2026 15h46 EAT | 2 | Ajout de la détection des nuits de haute saison pour R9 | `4a6f7a6` | Coefficients `[100,100,100]`, `[100,150,100]`, `[120,120]`, `[]`; nuits du 14 au 16 juillet `[100,150]` | `php tests/test-fidelite.php` : 21 cas PASS; syntaxe PHP vérifiée |
| 8 | 18/12/2026 15h50 EAT | 2 | Intégration de la remise de fidélité au devis (R9), en conservant le net R8 seul jusqu'à R10 | `3b40b12` | Exemples D (8 %/74 880 Ar), D2 (5 %/46 800 Ar), E (0 % haute saison), A (0 % client inconnu), vérifiés dans une copie `/tmp` avec contournements temporaires des bogues externes à R9 | `php -l src/Devis.php` et `php tests/test-fidelite.php` PASS. Le calcul réel du dépôt bloque sur `Class Bungalows\Parametre not found`; aucune correction des fichiers Personne A. |
| 9 | 18/12/2026 15h58 EAT | 2 | Ajout du choix de la remise la plus forte (R10) sans cumul et avec priorité à la longue durée en cas d'égalité | `133487f` | Exemples C, D, D2, F; égalités à 10 % et 5 %; aucune remise; arrondi entier | `php tests/test-remise.php` : 8 cas PASS; syntaxe PHP vérifiée |
| 10 | 18/12/2026 16h02 EAT | 2 | Intégration du choix de remise au devis (R10), sans cumul des remises R8 et R9 | `995358b` | Exemples A à F avec date simulée `2026-12-18` : totaux, remise retenue, net et ligne unique vérifiés dans une copie `/tmp` | `test-remise.php` (8 PASS), `test-fidelite.php` (21 PASS), `test-r8.php` (12 PASS); syntaxe et diff vérifiés. Copie `/tmp` requise pour contourner trois bogues préexistants de Personne A. |
| 11 | 18/12/2026 16h06 EAT | 2 | Clôture documentaire de R10 : cas limites, architecture et réponse à la question 3 vérifiés | `995358b` | Égalités 10 % et 5 %, exemple C (10 % retenus contre 8 %), aucune remise; tests correspondants dans `tests/test-remise.php` | Vérification de l'existence du hash R10 dans Git; `NOTES.md` complété sans changer le sens de la réponse à la question 3. |
| 12 | 18/12/2026 16h10 EAT | 2 | Ajout du calcul de la taxe de séjour R11, plafonnée aux sept premières nuits et appliquée aux adultes | `742eb44` | 2 adultes/3 nuits = 12 000 Ar; 2 adultes/14 nuits = 28 000 Ar; 3 adultes/5 nuits = 30 000 Ar; autres cas jusqu'à 30 nuits | `php tests/test-taxe.php` : 8 cas PASS; syntaxe des deux fichiers et `git diff --check` vérifiés |
| 13 | 18/12/2026 16h14 EAT | 2 | Intégration de la taxe de séjour dans le devis après la remise R10 | `a195f2e` | A, B, D, D2, E, F et H avec date du jour simulée `2026-12-18`; montants de taxe et totaux conformes dans une copie `/tmp` | `test-taxe.php` (8 PASS), `test-remise.php` (8 PASS), `test-fidelite.php` (21 PASS), `test-r8.php` (12 PASS); syntaxe et diff vérifiés. Copie temporaire requise pour contourner trois bogues préexistants de Personne A. |
| 14 | 18/12/2026 16h16 EAT | 2 | Ajout du calcul de l'acompte R12 : net entier à moins de 7 jours, sinon 30 % arrondis au millier supérieur et plafonnés au net | `45ea304` | Exemples A, B, D, D2, E, F, G et H; seuils de 6/7 jours; nets de 1 000 et 3 Ar | `php tests/test-acompte.php` : 12 cas PASS; syntaxe des deux fichiers et `git diff --check` vérifiés |
| 15 | 18/12/2026 16h19 EAT | 2 | Intégration de l'acompte R12 au devis après la taxe | `94d8912` | A, B, D, D2, E, F, G et H vérifiés dans une copie `/tmp`; l'acompte utilise le net hors taxe | `test-r8.php`, `test-fidelite.php`, `test-remise.php`, `test-taxe.php` et `test-acompte.php` PASS. `test-niveau1.php` échoue (« date impossible »), puis bloque sur `Class Bungalows\Parametre not found`; exemples d'acompte passés dans `/tmp` avec contournements temporaires des bogues de Personne A. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `0a34c06` | Les dates invalides/ordre invalide doivent interrompre les contrôles dépendants; validation R1/R3/R4 reliée à R2 dans le devis intégré. | Correction intégrée dans ce travail; hash après commit |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |


e153527 Ajout du contrôle de disponibilité
1516183 Préparation du travail individuel
