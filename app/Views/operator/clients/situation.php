<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Situation des Comptes Clients</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .container { max-width: 900px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .grid-stats { display: flex; gap: 20px; margin-top: 20px; margin-bottom: 30px; }
        .card { flex: 1; padding: 20px; border-radius: 8px; color: white; text-align: center; }
        .card-users { background-color: #34495e; }
        .card-money { background-color: #2c3e50; }
        .card-average { background-color: #7f8c8d; }
        .card h3 { margin: 0 0 10px 0; font-size: 1.1em; opacity: 0.9; }
        .card .valeur { font-size: 1.8em; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h1>Situation des Comptes Clients</h1>
    <hr>

    <!-- Cartes statistiques globales -->
    <div class="grid-stats">
        <div class="card card-users">
            <h3>Comptes Actifs</h3>
            <div class="valeur"><?= $totalClients ?></div>
        </div>
        <div class="card card-money">
            <h3>Masse Monétaire Totale</h3>
            <div class="valeur"><?= number_format($masseMonetaire, 2, ',', ' ') ?> Ar</div>
        </div>
        <div class="card card-average">
            <h3>Solde Moyen</h3>
            <div class="valeur"><?= number_format($soldeMoyen, 2, ',', ' ') ?> Ar</div>
        </div>
    </div>

    <h2>Liste détaillée des comptes</h2>
    <table>
        <thead>
            <tr>
                <th>ID Client</th>
                <th>Numéro de Téléphone</th>
                <th>Solde Actuel</th>
                <th>Date d'inscription (Automatique)</th>
                <th>Dernière activité</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($clients)): ?>
                <?php foreach ($clients as $c): ?>
                    <tr>
                        <td>#<?= $c['id'] ?></td>
                        <td><strong><?= esc($c['numero_telephone']) ?></strong></td>
                        <td style="font-weight: bold; color: <?= $c['solde_actuel'] > 0 ? '#27ae60' : '#333' ?>;">
                            <?= number_format($c['solde_actuel'], 2, ',', ' ') ?> Ar
                        </td>
                        <td><?= $c['cree_le'] ? date('d/m/Y H:i', strtotime($c['cree_le'])) : '---' ?></td>
                        <td><?= $c['modifie_le'] ? date('d/m/Y H:i', strtotime($c['modifie_le'])) : '---' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Aucun client n'est encore enregistré dans le système.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>