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