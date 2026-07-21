<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\BaremeFraisModel;
use App\Models\PrefixeModel;
use App\Models\TypeOperationModel; // Ajout du modèle d'opérations
use App\Models\EpargneModel; 

class TransfertController extends BaseController
{
    protected $clientModel;
    protected $transactionModel;
    protected $typeOperationModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->transactionModel = new TransactionModel();
        $this->typeOperationModel = new TypeOperationModel();
        $this->epargneModel = new EpargneModel(); // Initialisation
    }




    // Affiche le formulaire de transfert
    public function index()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        return view('client/operations/transfert');
    }
    public function store()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $sourceId = session()->get('client_id');
        $numeroDest = trim($this->request->getPost('numero_destination'));
        $montantSaisi = (float) $this->request->getPost('montant');
        $fraisRetraitInclus = $this->request->getPost('frais_retrait_inclus') === '1';

        if ($montantSaisi <= 0 || $numeroDest === session()->get('client_numero')) {
            return redirect()->back()->withInput()->with('error', 'Données de transfert invalides.');
        }

        // 1. IDENTIFIER L'OPÉRATEUR VIA LE PRÉFIXE
        $prefixeModel = new PrefixeModel();
        $operateur = $prefixeModel->obtenirOperateurParNumero($numeroDest);

        if (!$operateur) {
            return redirect()->back()->withInput()->with('error', "Ce numéro n'appartient à aucun opérateur valide.");
        }

        $isInterne = ((int) $operateur['est_interne'] === 1);

        // 2. VÉRIFICATION DU DESTINATAIRE EN BASE
        $destinataire = $this->clientModel->where('numero_telephone', $numeroDest)->first();
        if ($isInterne && !$destinataire) {
            return redirect()->back()->withInput()->with('error', "Destinataire introuvable sur notre réseau interne.");
        }

        // 3. RÉCUPÉRATION DES TYPES D'OPÉRATION VIA LES MODÈLES
        $typeTransfert = $this->typeOperationModel->where('code', 'TRANSFERT')->first();
        $typeRetrait = $this->typeOperationModel->where('code', 'RETRAIT')->first();

        if (!$typeTransfert || !$typeRetrait) {
            return redirect()->back()->with('error', "Erreur de configuration : types d'opération introuvables.");
        }

        $baremeModel = new BaremeFraisModel();

        // Initialisation des variables financières
        $partNotreCommission = 0.00;
        $partOperateurTiers = 0.00;
        $montantFraisTotaux = 0.00;
        $montantNetRecu = 0.00;
        $totalADebiter = 0.00;
        $f = 0;
        $ff = 0;

        // --- CALCUL DES COMPOSANTES FINANCIÈRES V2 ---
        if ($isInterne) {
            if ($fraisRetraitInclus) {
                // Utilisation du barème du RETRAIT
                $fraisRetrait = $baremeModel->calculerFraisV2($typeRetrait['id'], $montantSaisi);
                $fraisTransfert = $baremeModel->calculerFraisV2($typeTransfert['id'], $montantSaisi);
                $f = $fraisTransfert;
                $pourcentage = ($operateur['pourcentage'] * $fraisTransfert/100);
                $fraisTransfert = $fraisTransfert - $pourcentage;
                $ff = $fraisTransfert;



                $montantFraisTotaux = $fraisRetrait + $fraisTransfert;
                $partNotreCommission = $fraisTransfert;

                $totalADebiter = $montantSaisi + $fraisRetrait + $fraisTransfert;
                $montantNetRecu = $montantSaisi + $fraisRetrait ;
            } else {
                // Utilisation du barème du TRANSFERT
                $fraisTransfert = $baremeModel->calculerFraisV2($typeTransfert['id'], $montantSaisi);
                $f = $fraisTransfert;
                $pourcentage = ($operateur['pourcentage'] * $fraisTransfert/100);
                $fraisTransfert = $fraisTransfert - $pourcentage;
                $ff = $fraisTransfert;

                $montantFraisTotaux = $fraisTransfert;
                $partNotreCommission = $fraisTransfert;

                $totalADebiter = $montantSaisi + $fraisTransfert;
                $montantNetRecu = $montantSaisi;
            }

        } else {
            // AUTRE OPÉRATEUR (Frais de transfert standard + commission du tiers)
            $fraisTransfert = $baremeModel->calculerFraisV2($typeTransfert['id'], $montantSaisi);
            $partNotreCommission = $fraisTransfert;

            $pourcentageCommissionTiers = (float) $operateur['commission_supp_pourcentage'];
            $partOperateurTiers = ($montantSaisi * $pourcentageCommissionTiers) / 100;

            $montantFraisTotaux = $partNotreCommission + $partOperateurTiers;

            $totalADebiter = $montantSaisi + $montantFraisTotaux;
            $montantNetRecu = $montantSaisi;
        }

        // 4. VÉRIFICATION DU SOLDE
        $expediteur = $this->clientModel->find($sourceId);
        $soldeExpediteur = (float) $expediteur['solde_actuel'];

        if ($soldeExpediteur < $totalADebiter) {
            return redirect()->back()->withInput()->with('error', "Solde insuffisant. Requis : " . number_format($totalADebiter, 2, ',', ' ') . " Ar.");
        }

        // 5. EXÉCUTION DE LA TRANSACTION (Gestion des transactions SQL via le modèle)
        $this->transactionModel->db->transStart();

        // Débit Expéditeur
        $this->clientModel->update($sourceId, [
            'solde_actuel' => $soldeExpediteur - $totalADebiter
        ]);

        // Crédit Destinataire (Réseau interne uniquement)
        if ($isInterne && $destinataire) {

            

            $epargne = ($montantNetRecu * $destinataire['epargne']) / 100;
            $montantNetRecu = $montantNetRecu - $epargne;

            $this->clientModel->update($destinataire['id'], [
                'solde_actuel' => (float) $destinataire['solde_actuel'] + $montantNetRecu
            ]);
            $this->clientModel->update($destinataire['id'], [
                'solde_epargne' => (float) $destinataire['solde_epargne'] + $epargne
            ]);

        }

        // Historisation
        $this->transactionModel->insert([
            'reference' => 'TRA' . strtoupper(uniqid()),
            'client_source_id' => $sourceId,
            'client_destination_id' => $destinataire ? $destinataire['id'] : null,
            'type_operation_id' => $typeTransfert['id'],
            'operateur_dest_id' => $operateur['id'],
            'montant_brut' => $totalADebiter,
            'montant_frais' => $montantFraisTotaux,
            'montant_net' => $montantNetRecu,
            'frais_retrait_inclus' => $fraisRetraitInclus ? 1 : 0,
            'part_notre_commission' => $partNotreCommission,
            'part_operateur_tiers' => $partOperateurTiers,
            'statut' => 'succes'
        ]);

        $this->transactionModel->db->transComplete();

        // Message de retour
        if ($isInterne) {
            $msg = $fraisRetraitInclus 
                ? "Le frais de transfert doit etre " . $f . "mais avec un pourcentage de" . $operateur['pourcentage'] . "il devient" . $ff . ", envoye avec frais de retrait"
                : "Le frais de transfert doit etre " . $f . "mais avec un pourcentage de" . $operateur['pourcentage'] . "il devient" . $ff ;
                
        } else {
            $msg = "Transfert inter-réseau vers " . esc($operateur['nom']) . " finalisé avec succès.";
        }

        return redirect()->to('/client/dashboard')->with('success', $msg);
    }


    public function getPrefixesInternes()
    {
        $prefixeModel = new PrefixeModel();

        // Récupère uniquement les préfixes des opérateurs internes
        $prefixes = $prefixeModel->select('prefixe')
            ->join('operateurs', 'operateurs.id = prefixes.operateur_id')
            ->where('operateurs.est_interne', 1)
            ->findAll();

        // Extrait les valeurs dans un tableau simple : ['033', '037', ...]
        $listePrefixes = array_column($prefixes, 'prefixe');

        return $this->response->setJSON($listePrefixes);
    }


    public function multiple()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }
        return view('client/operations/transfert_multiple');
    }

    public function storeMultiple()
    {
        if (!session()->has('client_id')) {
            return redirect()->to('/client/login');
        }

        $sourceId = session()->get('client_id');
        $montantTotalSaisi = (float) $this->request->getPost('montant_total');
        $numerosPostes = $this->request->getPost('numeros');
        $fraisRetraitInclus = $this->request->getPost('frais_retrait_inclus') === '1';

        // Nettoyage des numéros
        $numerosDest = is_array($numerosPostes) ? array_filter(array_map('trim', $numerosPostes)) : [];
        $nombreDestinataires = count($numerosDest);

        if ($montantTotalSaisi <= 0 || $nombreDestinataires === 0) {
            return redirect()->back()->withInput()->with('error', 'Données de transfert multiple invalides.');
        }

        // Génération du code_groupe unique pour cette session d'envois multiples
        $codeGroupe = 'GRP' . strtoupper(uniqid());

        $montantParNumero = $montantTotalSaisi / $nombreDestinataires;

        $prefixeModel = new PrefixeModel();
        $baremeModel = new BaremeFraisModel();
        $typeOperationModel = new TypeOperationModel();

        $typeTransfert = $typeOperationModel->where('code', 'TRANSFERT')->first();
        $typeRetrait = $typeOperationModel->where('code', 'RETRAIT')->first();

        if (!$typeTransfert || !$typeRetrait) {
            return redirect()->back()->with('error', "Erreur de configuration : types d'opération introuvables.");
        }

        $detailsDestinataires = [];
        $totalGeneralADebiter = 0.00;

        foreach ($numerosDest as $numero) {
            if ($numero === session()->get('client_numero')) {
                return redirect()->back()->withInput()->with('error', "Vous ne pouvez pas inclure votre propre numéro.");
            }

            $operateur = $prefixeModel->obtenirOperateurParNumero($numero);
            if (!$operateur) {
                return redirect()->back()->withInput()->with('error', "Le numéro {$numero} n'appartient à aucun opérateur valide.");
            }

            $isInterne = ((int) $operateur['est_interne'] === 1);

            $destinataire = $this->clientModel->where('numero_telephone', $numero)->first();
            if ($isInterne && !$destinataire) {
                return redirect()->back()->withInput()->with('error', "Le destinataire {$numero} est introuvable sur notre réseau interne.");
            }

            $partNotreCommission = 0.00;
            $partOperateurTiers = 0.00;
            $montantFraisTotaux = 0.00;
            $montantNetRecu = 0.00;
            $totalADebiterLigne = 0.00;

            if ($isInterne) {
                if ($fraisRetraitInclus) {
                    $fraisRetrait = $baremeModel->calculerFraisV2($typeRetrait['id'], $montantParNumero);
                    $fraisTransfert = $baremeModel->calculerFraisV2($typeTransfert['id'], $montantParNumero);
                    $pourcentage = ($operateur['pourcentage'] * $fraisTransfert/100);
                    $fraisTransfert = $fraisTransfert - $pourcentage;
                    
                    $montantFraisTotaux = $fraisRetrait + $fraisTransfert;
                    $partNotreCommission = $fraisTransfert;
                    $totalADebiterLigne = $montantParNumero + $fraisRetrait + $fraisTransfert;
                    $montantNetRecu = $montantParNumero + $fraisRetrait ;
                } else {
                    $fraisTransfert = $baremeModel->calculerFraisV2($typeTransfert['id'], $montantParNumero);
                    $pourcentage = ($operateur['pourcentage'] * $fraisTransfert/100);
                    $fraisTransfert = $fraisTransfert - $pourcentage;
                    $montantFraisTotaux = $fraisTransfert;
                    $partNotreCommission = $fraisTransfert;
                    $totalADebiterLigne = $montantParNumero + $fraisTransfert;
                    $montantNetRecu = $montantParNumero;
                }
            } else {
                return redirect()->back()->withInput()->with('error', "Meme operateur uniquement");
            
            }

            $totalGeneralADebiter += $totalADebiterLigne;

            $detailsDestinataires[] = [
                'numero' => $numero,
                'is_interne' => $isInterne,
                'destinataire_id' => $destinataire ? $destinataire['id'] : null,
                'destinataire_solde' => $destinataire ? (float) $destinataire['solde_actuel'] : 0.00,
                'operateur_id' => $operateur['id'],
                'montant_brut' => $totalADebiterLigne,
                'montant_frais' => $montantFraisTotaux,
                'montant_net' => $montantNetRecu,
                'part_notre_commission' => $partNotreCommission,
                'part_operateur_tiers' => $partOperateurTiers
            ];
        }

        $expediteur = $this->clientModel->find($sourceId);
        $soldeExpediteur = (float) $expediteur['solde_actuel'];

        if ($soldeExpediteur < $totalGeneralADebiter) {
            return redirect()->back()->withInput()->with('error', "Solde insuffisant. Requis au total : " . number_format($totalGeneralADebiter, 2, ',', ' ') . " Ar.");
        }

        // Début de la transaction SQL
        $this->transactionModel->db->transStart();

        // Débit de l'expéditeur
        $this->clientModel->update($sourceId, [
            'solde_actuel' => $soldeExpediteur - $totalGeneralADebiter
        ]);

        // Insertion des lignes de transaction avec le code_groupe commun
        foreach ($detailsDestinataires as $detail) {
            if ($detail['is_interne'] && $detail['destinataire_id']) {
                $this->clientModel->update($detail['destinataire_id'], [
                    'solde_actuel' => $detail['destinataire_solde'] + $detail['montant_net']
                ]);
            }

            $this->transactionModel->insert([
                'reference' => 'TRA' . strtoupper(uniqid()),
                'code_groupe' => $codeGroupe, // Ajout crucial ici !
                'client_source_id' => $sourceId,
                'client_destination_id' => $detail['destinataire_id'],
                'type_operation_id' => $typeTransfert['id'],
                'operateur_dest_id' => $detail['operateur_id'],
                'montant_brut' => $detail['montant_brut'],
                'montant_frais' => $detail['montant_frais'],
                'montant_net' => $detail['montant_net'],
                'frais_retrait_inclus' => $fraisRetraitInclus ? 1 : 0,
                'part_notre_commission' => $detail['part_notre_commission'],
                'part_operateur_tiers' => $detail['part_operateur_tiers'],
                'statut' => 'succes'
            ]);
        }

        $this->transactionModel->db->transComplete();

        $msg = "Transfert multiple réussi ! Code groupe : {$codeGroupe}. Montant de base par numéro : " . number_format($montantParNumero, 2, ',', ' ') . " Ar.";

        return redirect()->to('/client/dashboard')->with('success', $msg);
    }
}


