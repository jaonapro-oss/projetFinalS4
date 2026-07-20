<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Barèmes de Frais</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .container { max-width: 900px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 30px;}
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; cursor: pointer; border: none;}
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .form-inline { display: flex; gap: 10px; align-items: center; background: #f0f0f0; padding: 15px; border-radius: 4px;}
        select, input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Configuration des Tarifs (Barèmes)</h1>
    <hr>

    <!-- Messages Flash -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p style="margin: 0;"><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2>Ajouter une tranche tarifaire</h2>
    <form action="<?= base_url('operator/baremes/store') ?>" method="post" class="form-inline">
        <?= csrf_field() ?>
        
        <select name="type_operation_id" required>
            <option value="">-- Type d'opération --</option>
            <?php foreach($types as $t): ?>
                <option value="<?= $t['id'] ?>" <?= old('type_operation_id') == $t['id'] ? 'selected' : '' ?>><?= esc($t['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="montant_min" placeholder="Montant Min (ex: 100)" value="<?= old('montant_min') ?>" required>
        <input type="text" name="montant_max" placeholder="Montant Max (ex: 5000)" value="<?= old('montant_max') ?>" required>
        <input type="text" name="frais_fixe" placeholder="Frais Fixe (ex: 150)" value="<?= old('frais_fixe') ?>" required>

        <button type="submit" class="btn btn-success">Ajouter la tranche</button>
    </form>

    <h2>Grille des Tarifs Actuels</h2>
    <table>
        <thead>
            <tr>
                <th>Type d'opération</th>
                <th>Tranche Montant</th>
                <th>Frais Fixe appliqué</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($baremes)): ?>
                <?php foreach ($baremes as $b): ?>
                    <tr>
                        <td><strong><?= esc($b['type_nom']) ?></strong></td>
                        <td>De <?= number_format($b['montant_min'], 2, ',', ' ') ?> à <?= number_format($b['montant_max'], 2, ',', ' ') ?></td>
                        <td><?= number_format($b['frais_fixe'], 2, ',', ' ') ?> Ar</td>
                        <td>
                            <a href="<?= base_url('operator/baremes/delete/'.$b['id']) ?>" class="btn btn-danger" onclick="return confirm('Supprimer cette tranche ?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun barème défini pour le moment.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>