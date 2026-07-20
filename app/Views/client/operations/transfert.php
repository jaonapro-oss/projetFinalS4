<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Faire un transfert<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex justify-center items-center py-6">
    <div class="w-full max-w-xl bg-surface rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <!-- En-tête de la carte avec indicateur visuel (Couleur Primary Apex Ledger) -->
        <div class="h-2 bg-primary w-full"></div>
        
        <div class="p-8">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined font-bold">send</span>
                </div>
                <h2 class="text-2xl font-extrabold text-secondary tracking-tight">Faire un transfert</h2>
            </div>
            
            <p class="text-sm text-on-surface-variant leading-relaxed mb-8">
                Envoyez des fonds instantanément à un autre utilisateur du réseau. Le numéro de téléphone cible doit être valide et déjà enregistré.
            </p>

            <form action="<?= base_url('client/transfert/store') ?>" method="post" class="space-y-6">
                <?= csrf_field() ?>

                <!-- Champ Numéro de téléphone -->
                <div class="space-y-2">
                    <label for="numero_destination" class="block text-sm font-bold text-secondary">
                        Numéro de téléphone du destinataire
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-secondary/50 text-[20px]">smartphone</span>
                        </div>
                        <input type="text"
                               id="numero_destination"
                               name="numero_destination"
                               placeholder="Ex: 033XXXXXXXX"
                               value="<?= old('numero_destination') ?>"
                               required
                               class="block w-full pl-11 pr-4 py-3.5 bg-surface-container-low border border-outline-variant/60 rounded-xl font-medium text-secondary placeholder:text-secondary/40 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-150">
                    </div>
                </div>

                <!-- Champ Montant -->
                <div class="space-y-2">
                    <label for="montant" class="block text-sm font-bold text-secondary">
                        Montant à transférer (Ar)
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-secondary font-bold text-sm">Ar</span>
                        </div>
                        <input type="number"
                               id="montant"
                               name="montant"
                               step="0.01"
                               min="1"
                               placeholder="Ex: 10000"
                               required
                               class="block w-full pl-10 pr-4 py-3.5 bg-surface-container-low border border-outline-variant/60 rounded-xl font-medium text-secondary placeholder:text-secondary/40 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-150">
                    </div>
                </div>

                <!-- Bouton d'action principal -->
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 py-4 bg-primary hover:opacity-90 text-white font-bold text-sm rounded-xl transition-all duration-150 active:scale-[0.98] shadow-md shadow-primary/10 hover:shadow-primary/20">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    Confirmer le transfert
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>