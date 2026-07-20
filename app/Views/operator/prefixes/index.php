<?= $this->extend('layout/operator') ?>

<?= $this->section('title') ?>Gestion des préfixes<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Form d'Ajout mis à jour -->
    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <h3 class="text-lg font-bold text-secondary mb-4">Ajouter un préfixe</h3>
        <form action="<?= base_url('operator/prefixes/store') ?>" method="post" class="grid gap-3 md:grid-cols-3">
            <?= csrf_field() ?>
            
            <!-- Sélection de l'opérateur lié -->
            <select name="operateur_id" required class="rounded-xl border border-outline-variant px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">-- Choisir l'opérateur --</option>
                <?php if(!empty($operateurs)): ?>
                    <?php foreach($operateurs as $op): ?>
                        <option value="<?= $op['id'] ?>" <?= old('operateur_id') == $op['id'] ? 'selected' : '' ?>>
                            <?= esc($op['nom']) ?> (<?= esc($op['code']) ?>)
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <!-- Saisie du préfixe -->
            <input type="text" name="prefixe" placeholder="Ex: 032" maxlength="3" value="<?= old('prefixe') ?>" class="rounded-xl border border-outline-variant px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary/20" required>
            
            <button type="submit" class="px-4 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-dark transition-colors">Enregistrer</button>
        </form>
    </section>

    <!-- Tableau d'affichage mis à jour -->
    <section class="bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-secondary">Préfixes valides</h3>
            <span class="text-sm text-on-surface-variant"><?= !empty($prefixes) ? count($prefixes) : 0 ?> éléments</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold uppercase">
                        <th class="pb-3">ID</th>
                        <th class="pb-3">Préfixe</th>
                        <th class="pb-3">Opérateur</th> <!-- Nouvelle colonne -->
                        <th class="pb-3">Statut</th>
                        <th class="pb-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 text-sm">
                    <?php if (!empty($prefixes)): ?>
                        <?php foreach ($prefixes as $p): ?>
                            <tr class="hover:bg-surface-container-low transition-colors duration-150">
                                <td class="py-4">#<?= $p['id'] ?></td>
                                <td class="py-4 font-mono font-bold text-xl text-primary"><?= esc($p['prefixe']) ?></td>
                                <td class="py-4 font-semibold text-secondary">
                                    <?= esc($p['operateur_nom'] ?? 'Non associé') ?>
                                </td>
                                <td class="py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold <?= $p['actif'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                        <?= $p['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td class="py-4">
                                    <div class="flex gap-2">
                                        <a href="<?= base_url('operator/prefixes/toggle/'.$p['id']) ?>" class="px-3 py-2 rounded-lg bg-secondary text-white text-sm font-semibold hover:opacity-90 transition-opacity">
                                            <?= $p['actif'] ? 'Désactiver' : 'Activer' ?>
                                        </a>
                                        <a href="<?= base_url('operator/prefixes/delete/'.$p['id']) ?>" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition-colors" onclick="return confirm('Supprimer ce préfixe ?')">
                                            Supprimer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-on-surface-variant">Aucun préfixe configuré.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>