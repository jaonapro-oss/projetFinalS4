<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Types d'Opérations</title>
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
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .form-inline { display: flex; gap: 10px; align-items: center; background: #f0f0f0; padding: 15px; border-radius: 4px;}
        input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Configuration des Types d'Opérations</h1>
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

    <h2>Créer un nouveau type</h2>
    <form action="<?= base_url('operator/types/store') ?>" method="post" class="form-inline">
        <?= csrf_field() ?>
        <input type="text" name="code" placeholder="Code (ex: RETRAIT)" value="<?= old('code') ?>" required>
        <input type="text" name="nom" placeholder="Nom Public (ex: Retrait en agence)" value="<?= old('nom') ?>" required>
        <button type="submit" class="btn btn-success">Créer</button>
    </form>

    <h2>Types Enregistrés</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Code Interne (Système)</th>
                <th>Nom Public</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($types)): ?>
                <?php foreach ($types as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><code><?= esc($t['code']) ?></code></td>
                        <td><?= esc($t['nom']) ?></td>
                        <td>
                            <a href="<?= base_url('operator/types/delete/'.$t['id']) ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce type d\'opération ?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun type d'opération configuré.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>