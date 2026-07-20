<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Gestion des barèmes<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Ajouter une tranche tarifaire</h3>
        <form action="<?= base_url('operator/baremes/store') ?>" method="post" class="grid gap-3 md:grid-cols-4">
            <?= csrf_field() ?>
            <select name="type_operation_id" required class="rounded-xl border border-outline-variant px-4 py-3">
                <option value="">-- Type d'opération --</option>
                <?php foreach($types as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= old('type_operation_id') == $t['id'] ? 'selected' : '' ?>><?= esc($t['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="montant_min" placeholder="Montant Min" value="<?= old('montant_min') ?>" required class="rounded-xl border border-outline-variant px-4 py-3">
            <input type="text" name="montant_max" placeholder="Montant Max" value="<?= old('montant_max') ?>" required class="rounded-xl border border-outline-variant px-4 py-3">
            <input type="text" name="frais_fixe" placeholder="Frais Fixe" value="<?= old('frais_fixe') ?>" required class="rounded-xl border border-outline-variant px-4 py-3">
            <button type="submit" class="md:col-span-4 px-4 py-3 rounded-xl bg-primary text-white font-semibold">Ajouter la tranche</button>
        </form>
    </section>

    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Grille des tarifs actuels</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                        <th class="pb-3">Type d'opération</th>
                        <th class="pb-3">Tranche montant</th>
                        <th class="pb-3">Frais fixe</th>
                        <th class="pb-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 text-sm">
                    <?php if (!empty($baremes)): ?>
                        <?php foreach ($baremes as $b): ?>
                            <tr>
                                <td class="py-4 font-semibold text-secondary"><?= esc($b['type_nom']) ?></td>
                                <td class="py-4">De <?= number_format($b['montant_min'], 2, ',', ' ') ?> à <?= number_format($b['montant_max'], 2, ',', ' ') ?></td>
                                <td class="py-4"><?= number_format($b['frais_fixe'], 2, ',', ' ') ?> Ar</td>
                                <td class="py-4">
                                    <a href="<?= base_url('operator/baremes/delete/'.$b['id']) ?>" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold" onclick="return confirm('Supprimer cette tranche ?')">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-on-surface-variant">Aucun barème défini pour le moment.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>