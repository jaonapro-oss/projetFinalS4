<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Mon Solde<?= $this->endSection() ?>


<?= $this->section('content') ?>


    <h2>Tableau de bord de votre compte</h2>
    <p>Bienvenue dans votre espace sécurisé mobile money.</p>

    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-top: 20px;">
        <h3 style="margin: 0; color: #7f8c8d; font-size: 1.1em; text-transform: uppercase;">Solde Actuel Disponible</h3>
        <!-- Remplacement des symboles par du texte explicite pour éviter tout conflit de rendu syntaxique -->
        <div style="font-size: 2.5em; font-weight: bold; color: #27ae60; margin-top: 10px;">
            <?= number_format($solde_actuel, 2, ',', ' ') ?> Ar
        </div>
    </div>
<?= $this->endSection() ?>