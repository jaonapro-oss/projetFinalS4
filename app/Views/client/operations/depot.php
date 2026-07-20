<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Faire un dépôt<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <h2 style="color: #2c3e50; margin-top: 0;">Faire un Dépôt</h2>
    <p style="color: #7f8c8d; font-size: 0.9em; margin-bottom: 25px;">
        Le crédit de votre compte est simulé automatiquement. Saisissez le montant et validez pour mettre à jour votre solde instantanément.
    </p>

    <form action="<?= base_url('client/depot/store') ?>" method="post">
        <?= csrf_field() ?>
        
        <div style="margin-bottom: 20px;">
            <label for="montant" style="display: block; font-weight: bold; margin-bottom: 8px; color: #34495e;">
                Montant à déposer (Ar)
            </label>
            <input type="number" 
                   id="montant" 
                   name="montant" 
                   step="0.01" 
                   min="1"
                   placeholder="Ex: 5000" 
                   style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 6px; box-sizing: border-box; font-size: 1.1em;" 
                   required 
                   autocomplete="off">
        </div>

        <button type="submit" style="width: 100%; background: #27ae60; color: white; border: none; padding: 14px; border-radius: 6px; font-size: 1em; font-weight: bold; cursor: pointer; transition: background 0.2s;">
            Valider le Dépôt
        </button>
    </form>
</div>
<?= $this->endSection() ?>