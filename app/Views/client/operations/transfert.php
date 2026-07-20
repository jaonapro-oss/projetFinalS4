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
                Envoyez des fonds instantanément à un autre utilisateur du réseau ou vers un opérateur mobile money externe tiers compatible.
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

                <!-- OPTION : Envoyer avec frais de retrait inclus (Uniquement pour le même opérateur) -->
                <div id="wrapper_frais_inclus" class="flex items-start gap-3 bg-surface-container-low p-4 rounded-xl border border-outline-variant/50 transition-all duration-200">
                    <div class="flex items-center h-5">
                        <input type="checkbox" 
                               name="frais_retrait_inclus" 
                               id="frais_retrait_inclus" 
                               value="1" 
                               <?= old('frais_retrait_inclus') === '1' ? 'checked' : '' ?> 
                               class="w-4 h-4 text-primary rounded border-outline-variant focus:ring-primary">
                    </div>
                    <label for="frais_retrait_inclus" class="text-sm font-medium text-secondary cursor-pointer select-none leading-tight">
                        Déduire les frais de retrait du montant envoyé 
                        <span class="block text-xs text-on-surface-variant/70 mt-0.5 font-normal">Le destinataire prend en charge les frais calculés selon le barème de retrait.</span>
                    </label>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputNumero = document.getElementById('numero_destination');
    const wrapperFrais = document.getElementById('wrapper_frais_inclus');
    const checkboxFrais = document.getElementById('frais_retrait_inclus');

    // Tableau qui sera alimenté par l'API
    let prefixesInternes = [];

    // Chargement dynamique des préfixes depuis l'API
    fetch('<?= base_url('api/prefixes-internes') ?>')
        .then(response => response.json())
        .then(data => {
            prefixesInternes = data;
            // Une fois chargé, on applique la règle au cas où le champ est pré-rempli
            gererAffichageOptionFrais();
        })
        .catch(error => console.error('Erreur lors du chargement des préfixes:', error));

    function gererAffichageOptionFrais() {
        const valeur = inputNumero.value.trim();
        
        // Si le numéro fait au moins 3 caractères, on vérifie son préfixe
        if (valeur.length >= 3) {
            const extrait = valeur.substring(0, 3);
            
            if (prefixesInternes.includes(extrait)) {
                // Même opérateur -> On affiche l'option
                wrapperFrais.style.opacity = '1';
                wrapperFrais.style.pointerEvents = 'auto';
                checkboxFrais.disabled = false;
            } else {
                // Autre opérateur -> Envoi hors réseau, option impossible
                wrapperFrais.style.opacity = '0.4';
                wrapperFrais.style.pointerEvents = 'none';
                checkboxFrais.checked = false;
                checkboxFrais.disabled = true;
            }
        } else {
            // Par défaut si vide ou incomplet
            wrapperFrais.style.opacity = '1';
            wrapperFrais.style.pointerEvents = 'auto';
            checkboxFrais.disabled = false;
        }
    }

    inputNumero.addEventListener('input', gererAffichageOptionFrais);
});
</script>
<?= $this->endSection() ?>