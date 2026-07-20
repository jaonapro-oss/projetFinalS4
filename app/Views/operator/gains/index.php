<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Situation des gains<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Cartes des scores / Totaux Généraux -->
<div class="grid gap-6 xl:grid-cols-3 mb-6">
    <div class="rounded-2xl bg-primary p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Gains Réseau Interne (Notre part)</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($totalGeneralInterne, 2, ',', ' ') ?> Ar</h3>
    </div>
    <div class="rounded-2xl bg-amber-600 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Gains Opérateurs Tiers (Part externe)</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($totalGeneralTiers, 2, ',', ' ') ?> Ar</h3>
    </div>
    <div class="rounded-2xl bg-emerald-600 p-6 text-white shadow-sm">
        <p class="text-sm opacity-80">Volume global des commissions</p>
        <h3 class="mt-2 text-2xl font-bold"><?= number_format($totalGlobal, 2, ',', ' ') ?> Ar</h3>
    </div>
</div>

<!-- Section Tableau de détails -->
<section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
    <h3 class="text-lg font-bold text-secondary mb-4">Détails des gains séparés par type de réseau</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                    <th class="pb-3">Service / Opération</th>
                    <th class="pb-3 text-right">Part Interne (Notre Gain)</th>
                    <th class="pb-3 text-right">Part Opérateurs Tiers</th>
                    <th class="pb-3 text-right">Total Collecté</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50 text-sm">
                <!-- RETRAITS -->
                <tr>
                    <td class="py-4 font-semibold text-secondary">Retrait d'argent</td>
                    <td class="py-4 text-right text-primary font-medium"><?= number_format($situation['RETRAIT']['interne'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right text-amber-700"><?= number_format($situation['RETRAIT']['tiers'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right font-bold text-secondary"><?= number_format($situation['RETRAIT']['interne'] + $situation['RETRAIT']['tiers'], 2, ',', ' ') ?> Ar</td>
                </tr>
                <!-- TRANSFERTS -->
                <tr>
                    <td class="py-4 font-semibold text-secondary">Transfert d'argent</td>
                    <td class="py-4 text-right text-primary font-medium"><?= number_format($situation['TRANSFERT']['interne'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right text-amber-700"><?= number_format($situation['TRANSFERT']['tiers'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right font-bold text-secondary"><?= number_format($situation['TRANSFERT']['interne'] + $situation['TRANSFERT']['tiers'], 2, ',', ' ') ?> Ar</td>
                </tr>
                <!-- DEPOTS -->
                <tr>
                    <td class="py-4 font-semibold text-secondary">Dépôt d'argent</td>
                    <td class="py-4 text-right text-primary font-medium"><?= number_format($situation['DEPOT']['interne'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right text-amber-700"><?= number_format($situation['DEPOT']['tiers'], 2, ',', ' ') ?> Ar</td>
                    <td class="py-4 text-right font-bold text-secondary"><?= number_format($situation['DEPOT']['interne'] + $situation['DEPOT']['tiers'], 2, ',', ' ') ?> Ar</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>