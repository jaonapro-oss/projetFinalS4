<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Historique des opérations<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-surface rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
    <!-- En-tête de la section Historique -->
    <div class="p-6 border-b border-outline-variant/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-secondary tracking-tight">Historique des transactions</h2>
            <p class="text-sm text-on-surface-variant mt-0.5">Suivi en temps réel de vos dépôts, retraits et transferts.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary text-white font-bold text-xs shadow-sm">
            <span class="material-symbols-outlined text-[16px]">list_alt</span>
            <?= count($transactions ?? []) ?> opérations
        </span>
    </div>

    <!-- Conteneur adaptatif pour le tableau -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant text-on-surface-variant text-xs font-semibold tracking-wider uppercase">
                    <th class="py-3 px-6">Date & Réf</th>
                    <th class="py-3 px-6">Type d'opération</th>
                    <th class="py-3 px-6">Détails / Tiers</th>
                    <th class="py-3 px-6 text-right">Montant Brut</th>
                    <th class="py-3 px-6 text-right">Frais</th>
                    <th class="py-3 px-6 text-right">Montant Net</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50 text-sm">
                <?php if (!empty($transactions)): ?>
                    <?php foreach ($transactions as $t): ?>
                        <?php
                        $clientId = session()->get('client_id');
                        $isSource = ((int) $t['client_source_id'] === (int) $clientId);

                        // Configuration dynamique selon la nature du flux (Thème Apex Ledger)
                        if ($t['type_code'] === 'DEPOT') {
                            $classeMontant = 'text-green-700 font-bold';
                            $prefixe = '+ ';
                            $details = 'Alimentation de compte';
                            $badgeStyle = 'bg-green-50 text-green-700 border-green-200';
                            $icon = 'call_received';
                        } elseif ($t['type_code'] === 'RETRAIT') {
                            $classeMontant = 'text-red-600 font-bold';
                            $prefixe = '- ';
                            $details = 'Retrait d\'espèces';
                            $badgeStyle = 'bg-red-50 text-red-600 border-red-200';
                            $icon = 'atm';
                        } else {
                            if ($isSource) {
                                $classeMontant = 'text-red-600 font-bold';
                                $prefixe = '- ';
                                $details = 'Envoyé à : ' . esc($t['dest_numero']);
                                $badgeStyle = 'bg-primary/5 text-primary border-primary/20';
                                $icon = 'call_made';
                            } else {
                                $classeMontant = 'text-green-700 font-bold';
                                $prefixe = '+ ';
                                $details = 'Reçu de : ' . esc($t['source_numero']);
                                $badgeStyle = 'bg-green-50 text-green-700 border-green-200';
                                $icon = 'call_received';
                            }
                        }
                        ?>
                        <tr class="group hover:bg-surface-container-low transition-colors duration-150">
                            <!-- Date & Référence -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="font-bold text-secondary"><?= date('d/m/Y H:i', strtotime($t['cree_le'])) ?></span>
                                <span class="block text-xs text-secondary/50 font-mono mt-0.5"><?= esc($t['reference']) ?></span>
                            </td>
                            <!-- Type d'opération (Badge avec Icône) -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border <?= $badgeStyle ?>">
                                    <span class="material-symbols-outlined text-[14px]"><?= $icon ?></span>
                                    <?= esc(ucfirst($t['type_nom'])) ?>
                                </span>
                            </td>
                            <!-- Tiers / Détails -->
                            <td class="py-4 px-6 text-on-surface-variant font-medium">
                                <?= $details ?>
                            </td>
                            <!-- Montant Brut -->
                            <td class="py-4 px-6 text-right font-medium text-secondary whitespace-nowrap">
                                <?= number_format($t['montant_brut'], 2, ',', ' ') ?> Ar
                            </td>
                            <!-- Frais -->
                            <td class="py-4 px-6 text-right text-secondary/60 whitespace-nowrap font-medium">
                                <?= (float) $t['montant_frais'] > 0 ? number_format($t['montant_frais'], 2, ',', ' ') . ' Ar' : '-' ?>
                            </td>
                            <!-- Montant Net (Coloré) -->
                            <td class="py-4 px-6 text-right whitespace-nowrap <?= $classeMontant ?>">
                                <?= $prefixe . number_format($t['montant_net'], 2, ',', ' ') ?> Ar
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Cas table vide -->
                    <tr>
                        <td colspan="6" class="text-center py-12 px-6 text-on-surface-variant">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-secondary/30 text-4xl">inbox</span>
                                <p class="font-medium">Aucune transaction enregistrée pour le moment.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>