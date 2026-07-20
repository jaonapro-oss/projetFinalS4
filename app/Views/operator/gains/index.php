<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Situation des Gains Opérateur</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .container { max-width: 800px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .grid-gains { display: flex; gap: 20px; margin-top: 20px; margin-bottom: 30px; }
        .card { flex: 1; padding: 20px; border-radius: 8px; color: white; text-align: center; }
        .card-retrait { background-color: #e67e22; }
        .card-transfert { background-color: #2980b9; }
        .card-total { background-color: #27ae60; }
        .card h3 { margin: 0 0 10px 0; font-size: 1.1em; opacity: 0.9; }
        .card .montant { font-size: 1.8em; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h1>Tableau de Bord : Situation des Gains</h1>
    <hr>

    <div class="grid-gains">
        <div class="card card-retrait">
            <h3>Gains sur Retraits</h3>
            <div class="montant"><?= number_format($situation['RETRAIT'], 2, ',', ' ') ?> Ar</div>
        </div>
        <div class="card card-transfert">
            <h3>Gains sur Transferts</h3>
            <div class="montant"><?= number_format($situation['TRANSFERT'], 2, ',', ' ') ?> Ar</div>
        </div>
        <div class="card card-total">
            <h3>Gain Total Opérateur</h3>
            <div class="montant"><?= number_format($totalGeneral, 2, ',', ' ') ?> Ar</div>
        </div>
    </div>

    <h2>Détails des gains par service</h2>
    <table>
        <thead>
            <tr>
                <th>Service / Opération</th>
                <th>Type de frais</th>
                <th>Total Collecté</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Retrait d'argent</strong></td>
                <td>Frais Fixes par tranche</td>
                <td><?= number_format($situation['RETRAIT'], 2, ',', ' ') ?> Ar</td>
            </tr>
            <tr>
                <td><strong>Transfert d'argent</strong></td>
                <td>Frais Fixes par tranche</td>
                <td><?= number_format($situation['TRANSFERT'], 2, ',', ' ') ?> Ar</td>
            </tr>
            <tr>
                <td><strong>Dépôt d'argent</strong></td>
                <td>Gratuit (Aucun frais)</td>
                <td><?= number_format($situation['DEPOT'], 2, ',', ' ') ?> Ar</td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>