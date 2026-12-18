# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRINIRINA Herimino  
**Numéro étudiant :** ETU4362  
**Binôme avec :** ANDRIANIRINA Anjara Nomen'Iavo Hasimanjaka (ETU4359)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h28 | ChatGPT, GPT-6 | Trouver la condition SQL permettant de détecter le chevauchement entre deux séjours. | Gardée | J'ai repris la condition et vérifié sa logique avec les exemples du tableau. | Relecture des 4 cas du tableau de l'énoncé. | — |
| 2 | 18/12/2026 15h37 EAT | Agent IA, GPT-6 | Implémenter isolément le calcul R9 de remise de fidélité et créer ses tests unitaires conformément aux seuils et à l'arrondi du TP. | Règles conservées telles que demandées : haute saison exclut la remise; 8 % dès 5 séjours, 5 % dès 2; calcul entier avec `intdiv`. | Création de `src/Fidelite.php` et `tests/test-fidelite.php`; commit code `6b9335e`. | Syntaxe PHP validée et `php tests/test-fidelite.php` : 10 cas PASS. | `6b9335e` |
| 3 | 18/12/2026 15h43 EAT | Agent IA, GPT-6 | Ajouter le comptage SQL des séjours terminés par courriel normalisé, statut confirmé et départ jusqu'au jour simulé, puis tester les cas demandés. | Requête unique liée conservée; courriel normalisé avec `strtolower(trim())`; filtre SQL sur `LOWER(TRIM(email))`, `CONFIRMEE` et `depart <= :jour`. | Ajout de `Fidelite::compterSejoursTermines()` et de fixtures/tests SQLite en mémoire, dont réservation annulée et départ égal au jour. Commit code `5c0bc27`. | `php -l` des deux fichiers et `php tests/test-fidelite.php` : tous les cas PASS; `git diff --check` PASS. | `5c0bc27` |
| 4 | 18/12/2026 15h46 EAT | Agent IA, GPT-6 | Ajouter une méthode pure qui détecte le coefficient haute saison 150 dans la liste par nuit et tester les cas demandés, y compris du 14 au 16 juillet. | Méthode conservée sans accès base ni dépendance à `Saison`; présence stricte de la valeur entière 150. | Ajout de `Fidelite::contientHauteSaison()` et tests des listes de coefficients et de juillet; commit code `4a6f7a6`. | `php -l` et `php tests/test-fidelite.php` : 21 cas PASS; `git diff --check` PASS. | `4a6f7a6` |
| 5 | 18/12/2026 15h50 EAT | Agent IA, GPT-6 | Intégrer la remise R9 dans `Devis::calculer()` après R8, tester les exemples D, D2, E et A, sans corriger les bogues de la Personne A. | Les consignes ont été suivies; R8 reste la seule remise déduite du net, avec `TODO R10`. Le test des exemples est fait dans une copie `/tmp` après contournements temporaires des dépendances A. | Ajout de la collecte des coefficients par nuit, du comptage client, des deux valeurs de sortie et de la ligne fidélité conditionnelle dans `src/Devis.php`; commit `3b40b12`. | Copie `/tmp` : D 8 %/74 880 Ar, D2 5 %/46 800 Ar, E et A 0 % (PASS). Dans le dépôt, calcul complet bloqué par `Class Bungalows\\Parametre not found`; syntaxe et test unitaire fidélité PASS. | `3b40b12` |
| 6 | 18/12/2026 15h52 EAT | Agent IA, GPT-6 | Clôturer R9 dans `NOTES.md` et vérifier les hashes, dates et jeux d'essai des deux journaux. | La distinction R9/R10 et les trois cas limites ont été documentés; les hashes ont été comparés à l'historique Git. | Ajout des lignes R9 et de la réponse à la question 3 dans `NOTES.md`; correction du chemin de classe dans le journal personnel; bilan personnel laissé à l'étudiant. | Les commits `6b9335e`, `5c0bc27`, `4a6f7a6` et `3b40b12` existent, avec dates réelles vérifiées; `git diff --check` exécuté. | `3b40b12` |
| 7 | 18/12/2026 15h58 EAT | Agent IA, GPT-6 | Créer une fonction pure qui choisit la plus forte des remises R8/R9, privilégie R8 à égalité, et tester les exemples R10. | Algorithme entier conservé; aucune addition des remises et aucun accès base/date. | Création de `src/Remise.php` et `tests/test-remise.php`; commit code `133487f`. | Syntaxe des deux fichiers et `php tests/test-remise.php` : 8 cas PASS; `git diff --check` PASS. | `133487f` |
| 8 | 18/12/2026 16h02 EAT | Agent IA, GPT-6 | Remplacer le TODO R10 dans le devis, retenir une seule remise R8/R9 et vérifier les exemples A à F. | Le choix de la remise la plus élevée est conservé, avec priorité à la longue durée à égalité; les champs R8/R9 historiques sont préservés. | Modification de `src/Devis.php` : calcul du montant/net retenu, ligne unique conditionnelle et champs `remise_type`, `remise_pourcentage`, `remise`, `net`; commit code `995358b`. | 8 tests remise, 21 fidélité et 12 R8 PASS. Exemples A–F PASS dans une copie `/tmp`; les bogues `Parametre.php` absent à l'autoload, table `parametre`/`parametres` incohérente et variable `$pourcentageSaison` indéfinie ont nécessité des contournements temporaires, sans modifier les fichiers de Personne A. | `995358b` |
| 9 | 18/12/2026 16h06 EAT | Agent IA, GPT-6 | Clôturer la documentation R10 : consigner trois cas limites, les rôles des classes R9/R10 et vérifier les lignes de journaux. | Les règles d'égalité, de non-cumul et d'absence de remise ainsi que les trois phrases de la réponse 3 sont conservées et clarifiées sans en changer le sens. | Ajout des cas R10 et des rôles de `Fidelite` et `Remise` dans `NOTES.md`; relecture des lignes R10 des journaux et vérification des hashes via Git. | Cas « égalité à 10 % », « égalité à 5 % », « exemple C » et « aucune remise » dans `tests/test-remise.php`; hashes `133487f` et `995358b` présents dans Git, dates de commits vérifiées. | `995358b` |
| 10 | 18/12/2026 16h10 EAT | Agent IA, GPT-6 | Créer la classe pure `Taxe` pour calculer la taxe adulte par nuit, plafonnée à sept nuits, et ajouter les tests R11 demandés. | Règle conservée exactement : 2 000 Ar par adulte pour au plus sept nuits; les enfants ne sont pas comptés. | Création de `src/Taxe.php` avec constantes de taux et plafond, plus `tests/test-taxe.php`; commit code `742eb44`. | Les huit cas demandés de `php tests/test-taxe.php` passent; syntaxe des deux fichiers et `git diff --check` vérifiés. | `742eb44` |
| 11 | 18/12/2026 16h14 EAT | Agent IA, GPT-6 | Ajouter la taxe R11 au devis après le net R10, sans la remettre, et vérifier les exemples A, B, D, D2, E, F et H. | La taxe est ajoutée au net pour former le total; elle reste distincte du sous-total et les champs `taxe`/`total` sont nuls si des erreurs sont présentes. | Modification de `src/Devis.php` pour ajouter les lignes taxe et total et les clés de sortie; commit code `a195f2e`. | Les tests taxe (8), remise (8), fidélité (21) et R8 (12) passent. Exemples A, B, D, D2, E, F et H vérifiés dans `/tmp`; contournements temporaires des défauts existants de chargement `Parametre`, nom de table paramètre et `$pourcentageSaison`, sans changer les fichiers de Personne A. | `a195f2e` |
| 12 | 18/12/2026 16h16 EAT | Agent IA, GPT-6 | Créer `Acompte::calculer()` et ses tests pour l'acompte R12, avec date du jour injectée, seuil de 7 jours, arrondi au millier supérieur et plafond au net. | La règle entière demandée est conservée : net complet sous 7 jours; sinon calcul 30 % et `min()` avec le net, sans appel à la date système. | Création de `src/Acompte.php` et `tests/test-acompte.php`; commit code `45ea304`. | `php tests/test-acompte.php` : 12 cas PASS, dont exemples A–H, seuils 6/7 jours et petits nets; syntaxe PHP et `git diff --check` PASS. | `45ea304` |


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
