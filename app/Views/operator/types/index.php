<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Gestion des types<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Créer un nouveau type</h3>
        <form action="<?= base_url('operator/types/store') ?>" method="post" class="grid gap-3 md:grid-cols-3">
            <?= csrf_field() ?>
            <input type="text" name="code" placeholder="Code interne" value="<?= old('code') ?>" required class="rounded-xl border border-outline-variant px-4 py-3">
            <input type="text" name="nom" placeholder="Nom public" value="<?= old('nom') ?>" required class="rounded-xl border border-outline-variant px-4 py-3">
            <button type="submit" class="px-4 py-3 rounded-xl bg-primary text-white font-semibold">Créer</button>
        </form>
    </section>

    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Types enregistrés</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                        <th class="pb-3">ID</th>
                        <th class="pb-3">Code interne</th>
                        <th class="pb-3">Nom public</th>
                        <th class="pb-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 text-sm">
                    <?php if (!empty($types)): ?>
                        <?php foreach ($types as $t): ?>
                            <tr>
                                <td class="py-4">#<?= $t['id'] ?></td>
                                <td class="py-4 font-mono text-primary"><?= esc($t['code']) ?></td>
                                <td class="py-4 text-secondary"><?= esc($t['nom']) ?></td>
                                <td class="py-4">
                                    <a href="<?= base_url('operator/types/delete/'.$t['id']) ?>" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold" onclick="return confirm('Supprimer ce type d\'opération ?')">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-on-surface-variant">Aucun type d'opération configuré.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>