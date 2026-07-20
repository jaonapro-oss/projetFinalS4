<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>Transfert Multiple<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex justify-center items-center py-6">
    <div class="w-full max-w-xl bg-surface rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <div class="h-2 bg-primary w-full"></div>
        
        <div class="p-8">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined font-bold">group</span>
                </div>
                <h2 class="text-2xl font-extrabold text-secondary tracking-tight">Transfert Multiple</h2>
            </div>
            
            <p class="text-sm text-on-surface-variant leading-relaxed mb-6">
                Saisissez un montant global. Il sera **équitablement divisé** entre tous les numéros valides listés ci-dessous.
            </p>

            <form action="<?= base_url('client/transfert-multiple/store') ?>" method="post" class="space-y-6">
                <?= csrf_field() ?>

                <!-- Champ Montant Total -->
                <div class="space-y-2">
                    <label for="montant_total" class="block text-sm font-bold text-secondary">
                        Montant total global à diviser (Ar)
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-secondary font-bold text-sm">Ar</span>
                        </div>
                        <input type="number"
                               id="montant_total"
                               name="montant_total"
                               step="0.01"
                               min="1"
                               placeholder="Ex: 30000 (Sera divisé par le nombre de numéros)"
                               required
                               class="block w-full pl-10 pr-4 py-3.5 bg-surface-container-low border border-outline-variant/60 rounded-xl font-medium text-secondary placeholder:text-secondary/40 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-150">
                    </div>
                </div>

                <!-- Section des Numéros Destinataires -->
                <div class="space-y-3">
                    <label class="block text-sm font-bold text-secondary">
                        Numéros des destinataires
                    </label>
                    
                    <!-- Conteneur pour l'ajout dynamique -->
                    <div id="liste_numeros" class="space-y-3">
                        <div class="flex items-center gap-2 item-numero">
                            <div class="relative flex-1 rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="material-symbols-outlined text-secondary/50 text-[20px]">smartphone</span>
                                </div>
                                <input type="text"
                                       name="numeros[]"
                                       placeholder="Ex: 033XXXXXXXX"
                                       required
                                       class="input-numero-dest block w-full pl-11 pr-4 py-3 bg-surface-container-low border border-outline-variant/60 rounded-xl font-medium text-secondary placeholder:text-secondary/40 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-150">
                            </div>
                            <!-- Pas de bouton supprimer sur le premier élément pour en garder au moins un -->
                            <div class="w-10"></div>
                        </div>
                    </div>

                    <!-- Bouton Ajouter un numéro -->
                    <button type="button" id="btn_ajouter_numero" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-primary bg-primary/5 hover:bg-primary/10 border border-primary/20 rounded-lg transition-colors mt-2">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        Ajouter un numéro
                    </button>
                </div>

                <!-- Option frais de retrait -->
                <div id="wrapper_frais_inclus" class="flex items-start gap-3 bg-surface-container-low p-4 rounded-xl border border-outline-variant/50 transition-all duration-200">
                    <div class="flex items-center h-5">
                        <input type="checkbox" 
                               name="frais_retrait_inclus" 
                               id="frais_retrait_inclus" 
                               value="1" 
                               class="w-4 h-4 text-primary rounded border-outline-variant focus:ring-primary">
                    </div>
                    <label for="frais_retrait_inclus" class="text-sm font-medium text-secondary cursor-pointer select-none leading-tight">
                        Déduire les frais de retrait des montants envoyés 
                        <span class="block text-xs text-on-surface-variant/70 mt-0.5 font-normal">
                            Valable uniquement si TOUS les numéros saisis sont sur le réseau interne. Les frais de retrait seront calculés individuellement sur chaque montant divisé.
                        </span>
                    </label>
                </div>

                <!-- Bouton soumission -->
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 py-4 bg-primary hover:opacity-90 text-white font-bold text-sm rounded-xl transition-all duration-150 active:scale-[0.98] shadow-md shadow-primary/10">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    Confirmer l'envoi multiple
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const conteneur = document.getElementById('liste_numeros');
    const btnAjouter = document.getElementById('btn_ajouter_numero');
    const wrapperFrais = document.getElementById('wrapper_frais_inclus');
    const checkboxFrais = document.getElementById('frais_retrait_inclus');

    let prefixesInternes = [];

    // Charger les préfixes depuis l'API interne
    fetch('<?= base_url('api/prefixes-internes') ?>')
        .then(response => response.json())
        .then(data => {
            prefixesInternes = data;
            verifierTousLesNumeros();
        })
        .catch(error => console.error('Erreur préfixes:', error));

    // Ajouter un nouveau champ numéro
    btnAjouter.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2 item-numero';
        div.innerHTML = `
            <div class="relative flex-1 rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-secondary/50 text-[20px]">smartphone</span>
                </div>
                <input type="text"
                       name="numeros[]"
                       placeholder="Ex: 033XXXXXXXX"
                       required
                       class="input-numero-dest block w-full pl-11 pr-4 py-3 bg-surface-container-low border border-outline-variant/60 rounded-xl font-medium text-secondary placeholder:text-secondary/40 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-150">
            </div>
            <button type="button" class="btn-supprimer-numero w-10 h-10 flex items-center justify-center rounded-xl bg-error/10 text-error hover:bg-error/20 transition-colors">
                <span class="material-symbols-outlined text-[20px]">delete</span>
            </button>
        `;
        conteneur.appendChild(div);
        
        // Lier l'événement de saisie au nouveau champ
        div.querySelector('.input-numero-dest').addEventListener('input', verifierTousLesNumeros);
    });

    // Écouteur pour la suppression d'un champ
    conteneur.addEventListener('click', function(e) {
        if (e.target.closest('.btn-supprimer-numero')) {
            e.target.closest('.item-numero').remove();
            verifierTousLesNumeros();
        }
    });

    // Lier le premier champ natif
    conteneur.querySelector('.input-numero-dest').addEventListener('input', verifierTousLesNumeros);

    // Fonction globale pour activer/désactiver l'option frais si un numéro externe existe
    function verifierTousLesNumeros() {
        const inputs = document.querySelectorAll('.input-numero-dest');
        let tousInternes = true;

        inputs.forEach(input => {
            const valeur = input.value.trim();
            if (valeur.length >= 3) {
                const prefixe = valeur.substring(0, 3);
                if (!prefixesInternes.includes(prefixe)) {
                    tousInternes = false; // Au moins un numéro est externe
                }
            }
        });

        if (tousInternes) {
            wrapperFrais.style.opacity = '1';
            wrapperFrais.style.pointerEvents = 'auto';
            checkboxFrais.disabled = false;
        } else {
            wrapperFrais.style.opacity = '0.4';
            wrapperFrais.style.pointerEvents = 'none';
            checkboxFrais.checked = false;
            checkboxFrais.disabled = true;
        }
    }
});
</script>
<?= $this->endSection() ?>