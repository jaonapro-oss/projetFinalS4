<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Situation des comptes clients<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid gap-6 xl:grid-cols-3">
    <div class="rounded-2xl bg-slate-700 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Comptes actifs</p>
        <h3 class="mt-2 text-2xl font-bold"><?= $totalClients ?></h3>
    </div>
    <div class="rounded-2xl bg-primary p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Masse monétaire totale</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($masseMonetaire, 2, ',', ' ') ?> Ar</h3>
    </div>
    <div class="rounded-2xl bg-emerald-600 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Solde moyen</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($soldeMoyen, 2, ',', ' ') ?> Ar</h3>
    </div>
</div>

<section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
    <h3 class="text-lg font-bold text-secondary mb-4">Liste détaillée des comptes</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                    <th class="pb-3">ID client</th>
                    <th class="pb-3">Numéro de téléphone</th>
                    <th class="pb-3">Solde actuel</th>
                    <th class="pb-3">Date d'inscription</th>
                    <th class="pb-3">Dernière activité</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50 text-sm">
                <?php if (!empty($clients)): ?>
                    <?php foreach ($clients as $c): ?>
                        <tr>
                            <td class="py-4">#<?= $c['id'] ?></td>
                            <td class="py-4 font-semibold text-secondary"><?= esc($c['numero_telephone']) ?></td>
                            <td class="py-4 font-semibold <?= $c['solde_actuel'] > 0 ? 'text-emerald-600' : 'text-secondary' ?>">
                                <?= number_format($c['solde_actuel'], 2, ',', ' ') ?> Ar
                            </td>
                            <td class="py-4"><?= $c['cree_le'] ? date('d/m/Y H:i', strtotime($c['cree_le'])) : '---' ?></td>
                            <td class="py-4"><?= $c['modifie_le'] ? date('d/m/Y H:i', strtotime($c['modifie_le'])) : '---' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-6 text-center text-on-surface-variant">Aucun client n'est encore enregistré dans le système.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>