<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Accueil | ETU3959 ETU4299</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;700;800&amp;family=JetBrains+Mono:wght@500&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#D80064",
                        "secondary": "#1A1E26",
                        "on-surface-variant": "#5C6470",
                        "surface": "#FFFFFF",
                        "surface-container-low": "#F8FAFC",
                        "outline-variant": "#E2E8F0"
                    },
                    "fontFamily": {
                        "display-lg": ["Hanken Grotesk"],
                        "body-lg": ["Hanken Grotesk"],
                        "headline-md": ["Hanken Grotesk"],
                        "body-md": ["Hanken Grotesk"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Hanken Grotesk', sans-serif;
            overflow-x: hidden;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    <!-- Main Container -->
    <main class="w-full max-w-[960px] grid grid-cols-1 md:grid-cols-12 bg-surface rounded-[24px] overflow-hidden shadow-xl min-h-[580px]">
        
        <!-- Left Illustration Side -->
        <section class="hidden md:flex md:col-span-5 relative bg-secondary items-center justify-center p-8 overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-48 h-48 bg-primary/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 flex flex-col items-center text-center max-w-sm">
                <div class="mb-6 max-w-[180px] transform hover:scale-[1.03] transition-transform duration-500">
                    <img class="w-full h-auto drop-shadow-xl"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJQnO-nN-9zGUcUBHzGbq0sQaG1CXXq3G10GIiBwGXcryqd4nGJibvmKJDSrAl__LJArBHaLfCgXFN0DeQby8FwhDnslwbrQsCav3gMK8ld6ZzYxdP_bc2NjXYLHAs7DmAbTwcgMo5_ff-inceKmeiBFm2eOWeZ2_bEawFIuvKg2Fkr8Y8gsvB3JUZm6MuMZ7s9sb1uHjeB-L_UHHK0YHMP0P0-KnaMMS0SFRBhSRWgIXPA9M8iaGBNsZrPAJ0pXCceUmnJ-l2M7e0" 
                        alt="Fintech Illustration"/>
                </div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight mb-2">Apex Ledger</h1>
                <p class="text-sm text-white/70 leading-relaxed">Gérez vos flux financiers en toute simplicité et sécurité.</p>
            </div>
        </section>

        <!-- Right Choice Side -->
        <section class="col-span-1 md:col-span-7 flex flex-col p-6 md:p-10 justify-between bg-surface">
            <!-- Mobile Top Header -->
            <div class="flex md:hidden items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center shadow-md">
                    <span class="material-symbols-outlined text-white text-[18px]" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                </div>
                <span class="text-lg font-bold text-secondary">Apex Ledger</span>
            </div>

            <!-- Header -->
            <div class="mb-4">
                <h2 class="text-3xl font-black text-primary tracking-tight mb-1">Bienvenue</h2>
                <p class="text-sm text-on-surface-variant">Veuillez sélectionner votre type d'espace pour continuer</p>
            </div>

            <!-- Central Content: Choice Cards -->
            <div class="flex flex-col gap-4 flex-grow justify-center my-4">
                
                <!-- Option 1: Espace Client -->
                <div onclick="selectProfile('client')" id="card-client" class="group relative flex items-center gap-4 p-4 rounded-xl bg-surface border-2 border-outline-variant hover:border-primary/50 cursor-pointer transition-all duration-200 shadow-sm hover:shadow-md">
                    <div class="w-12 h-12 rounded-lg bg-primary/5 text-primary group-hover:bg-primary group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200">
                        <span class="material-symbols-outlined text-[26px]">person</span>
                    </div>
                    <div class="flex-grow">
                        <h3 class="text-base font-bold text-secondary group-hover:text-primary transition-colors">Espace Client</h3>
                        <p class="text-xs text-on-surface-variant leading-snug mt-0.5">Consulter mon solde, effectuer des transferts et suivre mes transactions.</p>
                    </div>
                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-outline-variant group-hover:border-primary flex items-center justify-center transition-all shrink-0">
                        <div class="w-2.5 h-2.5 rounded-full bg-primary scale-0 transition-transform"></div>
                    </div>
                </div>

                <!-- Option 2: Espace Opérateur -->
                <div onclick="selectProfile('operateur')" id="card-operateur" class="group relative flex items-center gap-4 p-4 rounded-xl bg-surface border-2 border-outline-variant hover:border-primary/50 cursor-pointer transition-all duration-200 shadow-sm hover:shadow-md">
                    <div class="w-12 h-12 rounded-lg bg-secondary/5 text-secondary group-hover:bg-primary group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200">
                        <span class="material-symbols-outlined text-[26px]">support_agent</span>
                    </div>
                    <div class="flex-grow">
                        <h3 class="text-base font-bold text-secondary group-hover:text-primary transition-colors">Espace Opérateur / Distributeur</h3>
                        <p class="text-xs text-on-surface-variant leading-snug mt-0.5">Gérer le réseau, valider les dépôts/retraits et piloter l'activité de l'agence.</p>
                    </div>
                    <div class="radio-indicator w-5 h-5 rounded-full border-2 border-outline-variant group-hover:border-primary flex items-center justify-center transition-all shrink-0">
                        <div class="w-2.5 h-2.5 rounded-full bg-primary scale-0 transition-transform"></div>
                    </div>
                </div>

            </div>

            <!-- Action Button / Submit -->
            <div class="pb-4">
                <button id="btn-submit" disabled onclick="redirectUser()" class="w-full py-3.5 bg-on-surface-variant/20 text-on-surface-variant/60 rounded-full font-bold text-sm cursor-not-allowed transition-all flex items-center justify-center gap-2">
                    Continuer vers l'espace
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>

            <!-- Footer Small -->
            <footer class="pt-4 border-t border-outline-variant/30">
                <div class="flex items-center justify-center md:justify-start gap-4 opacity-50 text-[11px] font-bold text-secondary tracking-wider">
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">gpp_good</span>
                        <span>SÉCURISÉ</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">speed</span>
                        <span>INSTANTANÉ</span>
                    </div>
                </div>
            </footer>
        </section>
    </main>

    <!-- Background Orbs -->
    <div class="fixed inset-0 -z-10 bg-[#F8FAFC] pointer-events-none">
        <div class="absolute top-[-10%] right-[-5%] w-[30vw] h-[30vw] bg-primary/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[25vw] h-[25vw] bg-secondary/5 rounded-full blur-[80px]"></div>
    </div>

    <!-- Script de gestion de la sélection et redirection -->
    <script>
        let selectedProfile = null;

        function selectProfile(profile) {
            selectedProfile = profile;
            
            // Reset des styles de cartes
            ['client', 'operateur'].forEach(p => {
                const card = document.getElementById(`card-${p}`);
                const dot = card.querySelector('.radio-indicator div');
                const ring = card.querySelector('.radio-indicator');
                
                card.classList.remove('border-primary', 'bg-primary/5');
                card.classList.add('border-outline-variant', 'bg-surface');
                dot.classList.remove('scale-100');
                dot.classList.add('scale-0');
                ring.classList.remove('border-primary');
                ring.classList.add('border-outline-variant');
            });

            // Appliquer le style actif sur la carte cliquée
            const activeCard = document.getElementById(`card-${profile}`);
            const activeDot = activeCard.querySelector('.radio-indicator div');
            const activeRing = activeCard.querySelector('.radio-indicator');
            
            activeCard.classList.remove('border-outline-variant', 'bg-surface');
            activeCard.classList.add('border-primary', 'bg-primary/5');
            activeDot.classList.remove('scale-0');
            activeDot.classList.add('scale-100');
            activeRing.classList.remove('border-outline-variant');
            activeRing.classList.add('border-primary');

            // Activer le bouton de validation principal
            const btn = document.getElementById('btn-submit');
            btn.removeAttribute('disabled');
            btn.classList.remove('bg-on-surface-variant/20', 'text-on-surface-variant/60', 'cursor-not-allowed');
            btn.classList.add('bg-primary', 'text-white', 'shadow-md', 'shadow-primary/10', 'hover:scale-[1.01]', 'active:scale-[0.99]');
        }

        function redirectUser() {
            if (selectedProfile === 'client') {
                window.location.href = "<?= base_url('client/login') ?>"; 
            } else if (selectedProfile === 'operateur') {
                window.location.href = "<?= base_url('operator/clients-situation') ?>";
            }
        }
    </script>
</body>

</html>