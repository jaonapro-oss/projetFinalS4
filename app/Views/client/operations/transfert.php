<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Faire un transfert<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <h2 style="color: #2c3e50; margin-top: 0;">Faire un Transfert d'argent</h2>
    <p style="color: #7f8c8d; font-size: 0.9em; margin-bottom: 25px;">
        Envoyez des fonds instantanément à un autre utilisateur du réseau. Le numéro de téléphone cible doit être valide et déjà enregistré.
    </p>

    <form action="<?= base_url('client/transfert/store') ?>" method="post">
        <?= csrf_field() ?>
        
        <!-- Champ Numéro Destinataire -->
        <div style="margin-bottom: 20px;">
            <label for="numero_destination" style="display: block; font-weight: bold; margin-bottom: 8px; color: #34495e;">
                Numéro de téléphone du destinataire
            </label>
            <input type="text" 
                   id="numero_destination" 
                   name="numero_destination" 
                   placeholder="Ex: 033XXXXXXXX" 
                   value="<?= old('numero_destination') ?>"
                   style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 6px; box-sizing: border-box; font-size: 1em;" 
                   required>
        </div>

        <!-- Champ Montant -->
        <div style="margin-bottom: 25px;">
            <label for="montant" style="display: block; font-weight: bold; margin-bottom: 8px; color: #34495e;">
                Montant à transférer (Ar)
            </label>
            <input type="number" 
                   id="montant" 
                   name="montant" 
                   step="0.01" 
                   min="1"
                   placeholder="Ex: 10000" 
                   style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 6px; box-sizing: border-box; font-size: 1.1em;" 
                   required>
        </div>

        <button type="submit" style="width: 100%; background: #3498db; color: white; border: none; padding: 14px; border-radius: 6px; font-size: 1em; font-weight: bold; cursor: pointer; transition: background 0.2s;">
            Confirmer le Transfert
        </button>
    </form>
</div>
<?= $this->endSection() ?>