<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Préfixes Opérateur</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .container { max-width: 800px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; cursor: pointer; border: none;}
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .btn-secondary { background-color: #6c757d; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .form-group { margin-bottom: 15px; }
        input[type="text"] { padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Configuration Opérateur</h1>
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

    <h2>Ajouter un préfixe</h2>
    <form action="<?= base_url('operator/prefixes/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <input type="text" name="prefixe" placeholder="Ex: 033" maxlength="3" value="<?= old('prefixe') ?>">
            <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
    </form>

    <h2>Préfixes Valides</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Préfixe</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($prefixes)): ?>
                <?php foreach ($prefixes as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><strong><?= esc($p['prefixe']) ?></strong></td>
                        <td>
                            <span style="color: <?= $p['actif'] ? 'green' : 'red' ?>">
                                <?= $p['actif'] ? 'Actif' : 'Inactif' ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('operator/prefixes/toggle/'.$p['id']) ?>" class="btn btn-secondary">
                                <?= $p['actif'] ? 'Désactiver' : 'Activer' ?>
                            </a>
                            <a href="<?= base_url('operator/prefixes/delete/'.$p['id']) ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce préfixe ?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun préfixe configuré.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>