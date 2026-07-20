<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Situation des gains<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid gap-6 xl:grid-cols-3">
    <div class="rounded-2xl bg-orange-500 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Gains sur retraits</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($situation['RETRAIT'], 2, ',', ' ') ?> Ar</h3>
    </div>
    <div class="rounded-2xl bg-sky-600 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Gains sur transferts</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($situation['TRANSFERT'], 2, ',', ' ') ?> Ar</h3>
    </div>
    <div class="rounded-2xl bg-emerald-600 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Gain total opérateur</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($totalGeneral, 2, ',', ' ') ?> Ar</h3>
    </div>
</div>

<section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
    <h3 class="text-lg font-bold text-secondary mb-4">Détails des gains par service</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                    <th class="pb-3">Service / Opération</th>
                    <th class="pb-3">Type de frais</th>
                    <th class="pb-3">Total collecté</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50 text-sm">
                <tr>
                    <td class="py-4 font-semibold text-secondary">Retrait d'argent</td>
                    <td class="py-4">Frais fixes par tranche</td>
                    <td class="py-4 font-semibold"><?= number_format($situation['RETRAIT'], 2, ',', ' ') ?> Ar</td>
                </tr>
                <tr>
                    <td class="py-4 font-semibold text-secondary">Transfert d'argent</td>
                    <td class="py-4">Frais fixes par tranche</td>
                    <td class="py-4 font-semibold"><?= number_format($situation['TRANSFERT'], 2, ',', ' ') ?> Ar</td>
                </tr>
                <tr>
                    <td class="py-4 font-semibold text-secondary">Dépôt d'argent</td>
                    <td class="py-4">Gratuit (aucun frais)</td>
                    <td class="py-4 font-semibold"><?= number_format($situation['DEPOT'], 2, ',', ' ') ?> Ar</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>