# Feuille de Route — Projet Mobile Money (CodeIgniter 4)

Voici la répartition des tâches organisée en binôme pour le développement des modules de l'application.

---

## Phase 1 : Fondations & Configuration (Core Data)

###  Fitahiana (Backend & Base de données)
- [x ] **Migrations :** Écrire les scripts de création des tables dans `app/Database/Migrations/` (`prefixes`, `type_operations`, `bareme_frais`, `clients`, `transactions`).
- [x ] **Seeds :** Créer les fichiers de configuration dans `app/Database/Seeds/` pour peupler les données initiales (les préfixes comme 034, 032, 033, les types d'opérations et le barème des frais).
- [x ] **Modèles CI4 :** Configurer les 5 modèles dans `app/Models/` avec leurs règles de validation de base :
  - `PrefixeModel.php`
  - `TypeOperationModel.php`
  - `BaremeFraisModel.php`
  - `ClientModel.php`
  - `TransactionModel.php`

###  Jaona (Frontend & Architecture des Vues)
- [x ] **Architecture des Routes :** Organiser le fichier `app/Config/Routes.php` en définissant les groupes propres à l'opérateur et au client.
- [x ] **Gabarit Principal Client :** Créer le layout automatique `app/Views/layout/client.php` (avec gestion de la navigation, affichage du solde et lien de déconnexion).
- [x ] **Dashboard Client :** Créer la vue d'accueil `app/Views/client/dashboard.php` qui hérite du layout principal.

---

##  Phase 2 : Espace Opérateur (Back-Office & Statistiques)

###  Jaona (Logique Métier & Contrôleurs CRUD)
- [x ] **Moteur des CRUDs :** Développer la logique de gestion (Lecture, Ajout, Suppression) pour :
  - `PrefixeController.php`
  - `TypeOperationController.php`
  - `BaremeController.php`
- [x ] **Logique Situation Gain :** Coder l'extraction et le calcul des commissions dans `GainController.php`.
- [x ] **Logique Situation Client :** Écrire la méthode dans `SituationClientController.php` pour récupérer le profil complet et le volume de transaction d'un utilisateur.

###  Fitahiana (Interfaces Opérateur & Intégration)
- [x ] **Vues CRUD Opérateur :** Intégrer les interfaces d'administration:
  - `app/Views/operator/prefixes/index.php`
  - `app/Views/operator/types/index.php`
  - `app/Views/operator/baremes/index.php`
- [x ] **Interface des Gains :** Designer le tableau de bord des profits de l'opérateur dans `app/Views/operator/gains/index.php`.
- [x ] **Interface Fiche Client :** Intégrer la vue de synthèse dans `app/Views/operator/clients/situation.php`.

---

## 📱 Phase 3 : Espace Client (Authentification & Opérations Automatiques)

### Jaona (Moteur des Transactions)
- [x ] **Gestion des Sessions :** Coder la vérification des accès dans `AuthController.php`.
- [x ] **Moteur Dépôt (Automatique) :** Développer `DepotController.php` (crédit direct du solde, sans mot de passe).
- [x ] **Moteur Retrait (Automatique) :** Développer `RetraitController.php` (calcul automatique des frais selon le barème et débit du solde).
- [x ] **Moteur Transfert :** Développer `TransfertController.php` (gestion transactionnelle double : débit de l'expéditeur et crédit du destinataire).
- [x ] **Contrôleur Historique :** Écrire `Client/HistoriqueController.php` en suivant l'architecture du contrôleur général validée ensemble.

###  Fitahiana (Formulaires & Expérience Utilisateur)
- [x ] **Interface Login :** Intégrer le formulaire d'accès dans `app/Views/client/auth/login.php`.
- [x ] **Interface Dépôt :** Créer la vue `app/Views/client/operations/depot.php` (Montant + Validation).
- [x ] **Interface Retrait :** Créer la vue `app/Views/client/operations/retrait.php` 
- [x ] **Interface Transfert :** Créer la vue `app/Views/client/operations/transfert.php` (Numéro destinataire + Montant).
- [x ] **Vue Historique Client :** Intégrer la table d'historique dans `app/Views/client/operations/historique.php` (avec les badges de flux prévus).








#  Feuille de Route V2 


##  Phase 1 : Base de Données & Modèles

###  Fitahiana (Backend & Data)
- [x ] **Nouvelles Migrations SQL :**
  - Créer `CreateOperateursTable.php` (Gestion des partenaires tiers).
  - Modifier `CreatePrefixesTable.php` (Ajout de `operateur_id`).
  - Modifier `CreateTransactionsTable.php` (frais_retrait_inclus , part_notre_commission, part_operateur_tiers , operateur_dest_id, code_groupe pour transaction multiple ).
- [x ] **Seeder Global :** Mettre à jour `MobileMoneySeeder.php` avec les opérateurs et préfixes initiaux.
- [x ] **Modèles  V2 :**
  - Créer `OperateurModel.php`.
  - Modifier `PrefixeModel.php`, `BaremeFraisModel.php` et `TransactionModel.php`.

###  Jaona (Routes & Architecture V2)
- [x ] **Mise à jour des Routes (`Config/Routes.php`) :** Déclaration des routes opérateur, de la situation et de l'API préfixes.
- [x ] **Mise à jour du Layout Opérateur (`views/layout/operator.php`) :** Ajout des nouveaux accès dans la barre latérale.



##  Phase 2 : Espace Opérateur (Configuration & Gains)

###  Jaona (Logique Métier Opérateur)
- [x ] **CRUD Préfixes V2 :** Gestion de l'association préfixe <-> opérateur dans `PrefixeController.php`.
- [x ] **Contrôleur Opérateurs :** Gestion des taux de commission dans `OperateurController.php`.
- [x ] **Situation des Gains V2 :** Séparation des bénéfices internes et externes dans `GainController.php`.
- [x ] **Situation Inter-Opérateurs :** Calcul des balances de compensation financière entre réseaux.

###  Fitahiana (Interfaces d'Administration V2)
- [x ] **Vue Préfixes V2 (`views/operator/prefixes/index.php`) :** Intégration du sélecteur d'opérateur.
- [x ] **Vue Gestion Opérateurs (`views/operator/operateurs/index.php`) :** Interface des grilles de commissions partenaires.
- [x ] **Vue Gains V2 (`views/operator/gains/index.php`) :** Affichage de la ventilation des gains.
- [x ] **Vue Situation Opérateurs (`views/operator/gains/situation_operateurs.php`) :** Tableau des montants dus/à recevoir.



##  Phase 3 : Espace Client (Moteur de Transfert V2)

###  Jaona (Filtres & Logique des Transactions)
- [x ] **Sécurisation Auth (`AuthController.php`) :** Restriction d'accès aux numéros externes.
- [x ] **API Préfixes Internes :** Création de la méthode `getPrefixesInternes()`.
- [x ] **Moteur de Transfert V2 (`TransfertController.php`) :** Détection automatique du type de réseau, calcul des frais interop et gestion des frais de retrait inclus.
-  [x ] **Moteur de Transfert Multiple  (`TransfertController.php`) :** logique metier dans storeMultiple()
-  
-  .
### Fitahiana (Formulaires Dynamiques & UI Client)
- [x ] **Formulaire de Transfert V2 (`views/client/operations/transfert.php`) :** Appel API, détection visuelle réseau interne/externe et option "frais inclus".
- [x ]  **Formulaire de Transfert Multiple (`views/client/operations/transfert_multiple.php`) :** Appel API, détection visuelle réseau interne/externe et option "frais inclus", js pour gestion plusieurs numeros.
- [x ] **Menu de Navigation Client :** Ajout du bouton et de l'accès pour le transfert multiple.