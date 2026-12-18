# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANIRINA Anjara Nomen'Iavo Hasimanjaka  
**Numéro étudiant :** ETU004359  
**Binôme avec :** ANDRINIRINA Herimino (ETU004362)

## Règle

L'usage d'un assistant IA est autorisé, à condition de le déclarer dans ce journal. Je reste responsable du code livré et dois pouvoir l'expliquer et le modifier en séance.

## Mode d'emploi

Ce journal recense les échanges avec ChatGPT qui ont influencé le développement, les tests et l'organisation du projet.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | 11h48 | ChatGPT, GPT-6 | Aide à la création des méthodes de validation des dates. | Gardée et adaptée | Intégration des méthodes dans les classes du projet. | Départ égal à l'arrivée : refus. | `206ffca` |
| 1 | 12h01 | ChatGPT, GPT-6 | Proposition de données de test pour vérifier les dates et les capacités. | Modifiée | Adaptation des données aux cas de test du TP. | Vérification des capacités exactes et des dépassements. | `f79705b` |
| 2 | 12h10 | ChatGPT, GPT-6 | Aide à l'implémentation de la vérification des capacités du bungalow. | Gardée et adaptée | Intégration de la formule de calcul des places occupées. | Vanille : 2 adultes et 5 enfants, refus. | `0a34c06` |
| 3 | 13h15 | ChatGPT, GPT-6 | Aide à l'intégration des nouvelles règles R4 et à la refactorisation. | Modifiée après correction | Adaptation des conditions aux règles du TP. | Enfants sans adultes et séjour dépassant un an. | `9751cd6` |
| 4 | 13h32 | ChatGPT, GPT-6 | Aide à la préparation des tests croisés de disponibilité. | Gardée et adaptée | Modification des données de test pour vérifier les conflits. | Tests de disponibilité avec différentes périodes. | `ab02ce0` |
| 5 | 13h15 | ChatGPT, GPT-6 | Création des modèles de saisons et intégration du calcul des prix dans le devis. | Gardée et adaptée | Intégration des tables et des classes dans le projet. | Vérification des tarifs selon les saisons. | `cc3371a` |
| 6 | 14h14 | ChatGPT, GPT-6 | Proposition de tests pour vérifier le calcul du devis avant l'intégration de la disponibilité. | Gardée et adaptée | Adaptation des données aux différents cas du devis. | Vérification des montants et des règles de séjour. | `80bc15a` |
| 7 | 15h15 | ChatGPT, GPT-6 | Intégration de la disponibilité dans le calcul du devis. | Modifiée après correction | Déplacement de la logique métier et des requêtes SQL dans les classes plutôt que dans les routes. | Vérification des périodes réservées et des fermetures. | `ba3d128` |
| 8 | 16h30 | ChatGPT, GPT-6 | Conception de l'annulation avec calcul de pénalité selon la saison et le nombre de jours avant l'arrivée. | Gardée et adaptée | Création des tables de pénalité et intégration des calculs dans `Annulation`. | Vérification des pourcentages, de la pénalité, du remboursement et du reste dû. | `d6271b7` |
| 9 | 16h31 | ChatGPT, GPT-6 | Mise en place de la vérification de disponibilité et de l'enregistrement dans une même transaction. | Gardée et adaptée | Intégration de `BEGIN IMMEDIATE`, `COMMIT` et `ROLLBACK` dans `Reservation`. | Vérification de l'enregistrement et de la transaction. | `82c8d7f` |
| 10 | Après 16h31 | ChatGPT, GPT-6 | Aide à l'intégration des routes de devis, de réservation et d'annulation dans FlightPHP. | Modifiée après correction | Réorganisation des routes pour les déclarer avant `Flight::start()` et conserver la logique métier dans les classes. | Vérification des différentes routes. | `d6271b7`  |
| 11 | Après 16h31 | ChatGPT, GPT-6 | Ajout d'un mécanisme de débogage pour afficher les erreurs PHP. | Réponse modifiée à ma demande | Suppression des styles et du HTML supplémentaire ; conservation uniquement de `<pre>`. | Vérification de l'affichage du message, du fichier, de la ligne et de la trace. | `d6271b7`  |
| 12 | Après 16h31 | ChatGPT, GPT-6 | Recherche de la cause du statut qui reste CONFIRMEE après une annulation. | Modifiée après vérification |