<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Configuration des Commissions Opérateurs<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Grille des opérateurs & commissions inter-réseaux</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                        <th class="pb-3">Code</th>
                        <th class="pb-3">Nom du réseau</th>
                        <th class="pb-3">Type</th>
                        <th class="pb-3">Commission Supp. (%)</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 text-sm">
                    <?php if (!empty($operateurs)): ?>
                        <?php foreach ($operateurs as $op): ?>
                            <tr class="hover:bg-surface-container-low transition-colors duration-150">
                                <td class="py-4 font-mono font-bold text-primary"><?= esc($op['code']) ?></td>
                                <td class="py-4 font-semibold text-secondary"><?= esc($op['nom']) ?></td>
                                <td class="py-4">
                                    <?php if ((int)$op['est_interne'] === 1): ?>
                                        <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-2.5 py-0.5 text-xs font-bold">Réseau Interne</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center rounded-full bg-orange-100 text-orange-700 px-2.5 py-0.5 text-xs font-bold">Autre Opérateur</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4">
                                    <?php if ((int)$op['est_interne'] === 1): ?>
                                        <span class="text-on-surface-variant italic text-xs">Sans objet (0.00 %)</span>
                                    <?php else: ?>
                                        <!-- Formulaire direct pour modifier le pourcentage -->
                                        <form action="<?= base_url('operator/operateurs/update-commission/'.$op['id']) ?>" method="post" class="flex items-center gap-2">
                                            <?= csrf_field() ?>
                                            <input type="number" step="0.01" name="commission_supp_pourcentage" value="<?= (float)$op['commission_supp_pourcentage'] ?>" class="w-20 rounded-lg border border-outline-variant px-2 py-1 text-center font-semibold focus:outline-none focus:ring-1 focus:ring-primary" min="0" max="100">
                                            <span class="font-bold text-secondary">%</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 text-right">
                                    <?php if ((int)$op['est_interne'] !== 1): ?>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 transition-opacity">Mettre à jour</button>
                                        </form>
                                    <?php else: ?>
                                        ---
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-on-surface-variant">Aucun opérateur configuré.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>