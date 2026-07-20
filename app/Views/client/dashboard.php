<?= $this->extend('layout/client') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-12 gap-6">

    <!-- Carte du Solde (Compte Héro) -->
    <section class="col-span-12 lg:col-span-5 relative overflow-hidden rounded-2xl p-6 flex flex-col justify-between min-h-[100px] shadow-md bg-secondary text-white">
        <div class="relative z-10">
            <div class="flex justify-between items-start">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary/20 border border-primary/30 text-white text-xs font-semibold">
                    <span class="material-symbols-outlined text-[14px] mr-1" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    Sécurisé
                </span>
                <span class="material-symbols-outlined opacity-50">contactless</span>
            </div>
            <div class="mt-8">
                <p class="text-sm text-white/70">Solde actuel disponible</p>
                <h3 class="text-4xl font-extrabold font-headline-md mt-1 tracking-tight">
                    <?= number_format((float) $solde_actuel, 2, ',', ' ') ?> Ar
                </h3>
            </div>
        </div>
        <div class="relative z-10 flex justify-between items-end">
            
            <div class="w-12 h-8 bg-white/10 rounded flex items-center justify-center border border-white/20">
                <div class="flex -space-x-2">
                    <div class="w-4 h-4 rounded-full bg-primary"></div>
                    <div class="w-4 h-4 rounded-full bg-white/40"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Actions Rapides -->
    <section class="col-span-12 lg:col-span-7 grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="<?= base_url('client/depot') ?>" class="bg-surface p-6 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col items-center justify-center text-center group hover:bg-primary hover:text-white transition-all duration-200 cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-primary/10 group-hover:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                <span class="material-symbols-outlined text-primary group-hover:text-white">add_circle</span>
            </div>
            <span class="text-sm font-bold text-secondary group-hover:text-white">Dépôt</span>
        </a>
        
        <a href="<?= base_url('client/retrait') ?>" class="bg-surface p-6 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col items-center justify-center text-center group hover:bg-primary hover:text-white transition-all duration-200 cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-primary/10 group-hover:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                <span class="material-symbols-outlined text-primary group-hover:text-white">remove_circle</span>
            </div>
            <span class="text-sm font-bold text-secondary group-hover:text-white">Retrait</span>
        </a>
        
        <a href="<?= base_url('client/transfert') ?>" class="bg-surface p-6 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col items-center justify-center text-center group hover:bg-primary hover:text-white transition-all duration-200 cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-primary/10 group-hover:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                <span class="material-symbols-outlined text-primary group-hover:text-white">swap_horiz</span>
            </div>
            <span class="text-sm font-bold text-secondary group-hover:text-white">Transfert</span>
        </a>
        
        <a href="<?= base_url('client/historique') ?>" class="bg-surface p-6 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col items-center justify-center text-center group hover:bg-primary hover:text-white transition-all duration-200 cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-primary/10 group-hover:bg-white/20 flex items-center justify-center mb-2 transition-colors">
                <span class="material-symbols-outlined text-primary group-hover:text-white">list_alt</span>
            </div>
            <span class="text-sm font-bold text-secondary group-hover:text-white">Historique</span>
        </a>

       
    </section>

    <!-- Section Transactions Récentes -->
    <section class="col-span-12 lg:col-span-8 bg-surface rounded-2xl shadow-sm border border-outline-variant/30 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-lg font-bold text-secondary">Transactions Récentes</h4>
            <a href="<?= base_url('client/historique') ?>" class="text-primary text-sm font-bold hover:underline">Voir tout</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant text-xs font-semibold">
                        <th class="pb-3">Type</th>
                        <th class="pb-3">Description</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3 text-right">Montant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 text-sm">
                    <?php if (!empty($transactions)): ?>
                        <?php foreach ($transactions as $transaction): ?>
                            <?php
                            $clientId = session()->get('client_id');
                            $isSource = ((int) ($transaction['client_source_id'] ?? 0) === (int) $clientId);

                            if (($transaction['type_nom'] ?? '') === 'DEPOT') {
                                $label = 'Dépôt reçu';
                                $icon = 'call_received';
                                $amountClass = 'text-green-700';
                                $prefix = '+';
                                $description = esc($transaction['reference'] ?? 'Dépôt');
                            } elseif (($transaction['type_nom'] ?? '') === 'RETRAIT') {
                                $label = 'Retrait';
                                $icon = 'south_west';
                                $amountClass = 'text-red-600';
                                $prefix = '-';
                                $description = esc($transaction['reference'] ?? 'Retrait');
                            } elseif ($isSource) {
                                $label = 'Transfert sortant';
                                $icon = 'call_made';
                                $amountClass = 'text-red-600';
                                $prefix = '-';
                                $description = 'Vers : ' . esc($transaction['reference'] ?? 'destinataire');
                            } else {
                                $label = 'Transfert reçu';
                                $icon = 'call_received';
                                $amountClass = 'text-green-700';
                                $prefix = '+';
                                $description = 'De : ' . esc($transaction['reference'] ?? 'expéditeur');
                            }
                            ?>
                            <tr class="group hover:bg-surface-container-low transition-colors duration-150">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]"><?= $icon ?></span>
                                    </div>
                                    <span class="font-bold text-secondary"><?= esc($label) ?></span>
                                </td>
                                <td class="py-4 text-on-surface-variant"><?= $description ?></td>
                                <td class="py-4 text-on-surface-variant">
                                    <?= date('d M Y, H:i', strtotime($transaction['cree_le'])) ?>
                                </td>
                                <td class="py-4 text-right font-bold <?= $amountClass ?>">
                                    <?= $prefix ?> <?= number_format((float) ($transaction['montant_net'] ?? 0), 2, ',', ' ') ?> Ar
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-on-surface-variant">
                                Aucune transaction récente pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Droite : Widget Sécurité & Taux -->
    <section class="col-span-12 lg:col-span-4 flex flex-col gap-6">
        <div class="bg-surface rounded-2xl shadow-sm border-l-4 border-primary border-t border-r border-b border-outline-variant/30 p-6">
            <div class="flex items-center gap-3 mb-3">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">gpp_good</span>
                <h4 class="text-xs font-bold text-secondary uppercase tracking-wider">Sécurité Certifiée</h4>
            </div>
            <p class="text-xs text-on-surface-variant leading-relaxed">
                Votre compte bénéficie d'une protection de niveau bancaire. Nous utilisons le chiffrement AES-256 pour chaque transaction.
            </p>
            <div class="mt-4 pt-4 border-t border-outline-variant space-y-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                    <span>Surveillance 24/7 contre la fraude</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                    <span>Alertes instantanées</span>
                </div>
            </div>
        </div>

       
    </section>
</div>
<?= $this->endSection() ?>