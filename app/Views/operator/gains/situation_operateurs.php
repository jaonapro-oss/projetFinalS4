<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Situation des transferts par opérateur<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <h2 class="text-2xl font-extrabold text-secondary tracking-tight">Flux des transferts par opérateur</h2>
    <p class="text-sm text-on-surface-variant mt-1">
        Visualisation globale des volumes financiers (Bruts et Nets) expédiés vers chaque réseau mobile money.
    </p>
</div>

<section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                    <th class="pb-3">Opérateur</th>
                    <th class="pb-3 text-center">Type de réseau</th>
                    <th class="pb-3 text-center">Nombre d'envois</th>
                    <th class="pb-3 text-right">Volume Brut (Débité)</th>
                    <th class="pb-3 text-right">Commissions Tiers</th>
                    <th class="pb-3 text-right">Volume Net (Reçu)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50 text-sm">
                <?php if (!empty($fluxOperateurs)): ?>
                    <?php foreach ($fluxOperateurs as $flux): ?>
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <!-- Nom de l'opérateur -->
                            <td class="py-4 font-bold text-secondary">
                                <?= esc($flux['operateur_nom']) ?>
                            </td>
                            
                            <!-- Type de réseau (Interne / Externe) -->
                            <td class="py-4 text-center">
                                <?php if ((int)$flux['est_interne'] === 1): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                        Réseau Interne
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        Externe (Tiers)
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Nombre de transactions -->
                            <td class="py-4 text-center font-medium text-on-surface-variant">
                                <?= $flux['total_transactions'] ?>
                            </td>

                            <!-- Montant Brut total -->
                            <td class="py-4 text-right font-medium text-secondary">
                                <?= number_format($flux['volume_brut'], 2, ',', ' ') ?> Ar
                            </td>

                            <!-- Part reversée au tiers -->
                            <td class="py-4 text-right text-amber-700">
                                <?= (int)$flux['est_interne'] === 1 ? '-' : number_format($flux['commission_tiers'], 2, ',', ' ') . ' Ar' ?>
                            </td>

                            <!-- Montant Net reçu -->
                            <td class="py-4 text-right font-bold text-emerald-600">
                                <?= number_format($flux['volume_net'], 2, ',', ' ') ?> Ar
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-8 text-center text-on-surface-variant/60 italic">
                            Aucun transfert enregistré pour le moment.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>