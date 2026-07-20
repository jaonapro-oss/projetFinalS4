<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Historique des opérations<?= $this->endSection() ?>
<?= $this->section('style') ?>
   
    table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border-radius: 6px; }
    th, td { padding: 14px; text-align: left; border-bottom: 1px solid #eef2f5; }
    th { background-color: #f8f9fa; color: #666; font-weight: 600; text-transform: uppercase; font-size: 12px; }
    .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; display: inline-block; }
    .badge-success { background-color: #d4edda; color: #155724; }
    .badge-danger { background-color: #f8d7da; color: #721c24; }
    .badge-info { background-color: #d1ecf1; color: #0c5460; }
    .text-credit { color: #28a745; font-weight: bold; }
    .text-debit { color: #dc3545; font-weight: bold; }
    .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; font-weight: bold; }
    .muted { color: #999; font-size: 13px; }
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Historique des Transactions</h1>
<p class="subtitle">Suivi en temps réel de vos dépôts, retraits et transferts.</p>

<table>
    <thead>
        <tr>
            <th>Date & Réf</th>
            <th>Type d'opération</th>
            <th>Détails / Tiers</th>
            <th>Montant Brut</th>
            <th>Frais</th>
            <th>Montant Net</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($transactions)): ?>
            <?php foreach ($transactions as $t): ?>
                <?php
                $clientId = session()->get('client_id');
                // Déterminer si l'argent sort ou entre pour ce client spécifique
                $isSource = ((int) $t['client_source_id'] === (int) $clientId);

                // Style et affichage selon le contexte
                if ($t['type_code'] === 'DEPOT') {
                    $classeMontant = 'text-credit';
                    $prefixe = '+ ';
                    $details = 'Alimentation de compte';
                } elseif ($t['type_code'] === 'RETRAIT') {
                    $classeMontant = 'text-debit';
                    $prefixe = '- ';
                    $details = 'Retrait d\'espèces';
                } else { // Cas du TRANSFERT
                    if ($isSource) {
                        $classeMontant = 'text-debit';
                        $prefixe = '- ';
                        $details = 'Envoyé à : ' . esc($t['dest_numero']);
                    } else {
                        $classeMontant = 'text-credit';
                        $prefixe = '+ ';
                        $details = 'Reçu de : ' . esc($t['source_numero']);
                    }
                }
                ?>
                <tr>
                    <td>
                        <strong><?= date('d/m/Y H:i', strtotime($t['cree_le'])) ?></strong><br>
                        <span class="muted"><?= esc($t['reference']) ?></span>
                    </td>
                    <td>
                        <span class="badge <?= $isSource ? 'badge-danger' : 'badge-success' ?>">
                            <?= esc(ucfirst($t['type_nom'])) ?>
                        </span>
                    </td>
                    <td><?= $details ?></td>
                    <td><?= number_format($t['montant_brut'], 2, ',', ' ') ?> Ar</td>
                    <td class="muted">
                        <?= (float) $t['montant_frais'] > 0 ? number_format($t['montant_frais'], 2, ',', ' ') . ' Ar' : '-' ?>
                    </td>
                    <td class="<?= $classeMontant ?>">
                        <?= $prefixe . number_format($t['montant_net'], 2, ',', ' ') ?> Ar
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                    Aucune transaction enregistrée pour le moment.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?= $this->endSection() ?>