<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Connexion | Apex Ledger</title>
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
        .input-focus-accent:focus-within {
            border-color: #D80064;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(216 0 100 / 0.05);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    <!-- Main Container (Largeur et hauteur ajustées plus petites) -->
    <main class="w-full max-w-[960px] grid grid-cols-1 md:grid-cols-12 bg-surface rounded-[24px] overflow-hidden shadow-xl min-h-[580px]">
        
        <!-- Left Illustration Side (Plus compact) -->
        <section class="hidden md:flex md:col-span-5 relative bg-primary/5 items-center justify-center p-8 overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-48 h-48 bg-primary/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 flex flex-col items-center text-center max-w-sm">
                <div class="mb-6 max-w-[180px] transform hover:scale-[1.03] transition-transform duration-500">
                    <img class="w-full h-auto drop-shadow-xl"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJQnO-nN-9zGUcUBHzGbq0sQaG1CXXq3G10GIiBwGXcryqd4nGJibvmKJDSrAl__LJArBHaLfCgXFN0DeQby8FwhDnslwbrQsCav3gMK8ld6ZzYxdP_bc2NjXYLHAs7DmAbTwcgMo5_ff-inceKmeiBFm2eOWeZ2_bEawFIuvKg2Fkr8Y8gsvB3JUZm6MuMZ7s9sb1uHjeB-L_UHHK0YHMP0P0-KnaMMS0SFRBhSRWgIXPA9M8iaGBNsZrPAJ0pXCceUmnJ-l2M7e0" 
                        alt="Fintech Illustration"/>
                </div>
                <h1 class="text-2xl font-extrabold text-primary tracking-tight mb-2">Apex Ledger</h1>
                <p class="text-sm text-primary leading-relaxed">Votre portefeuille mobile premium sécurisé et instantané.</p>
            </div>
        </section>

        <!-- Right Form Side (Marges & Paddings réduits) -->
        <section class="col-span-1 md:col-span-7 flex flex-col p-6 md:p-10 justify-between bg-surface">
            <!-- Mobile Top Header -->
            <div class="flex md:hidden items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center shadow-md">
                    <span class="material-symbols-outlined text-white text-[18px]" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                </div>
                <span class="text-lg font-bold text-secondary">Apex Ledger</span>
            </div>

            <!-- Form Header (Titre Rose ajusté) -->
            <div class="mb-6">
                <h2 class="text-3xl font-black text-primary tracking-tight mb-1">Bienvenue</h2>
                <p class="text-sm text-on-surface-variant">Accédez en un instant à votre espace client</p>
            </div>

            <!-- Central Content -->
            <div class="flex flex-col gap-5 flex-grow justify-center">
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="flex items-start gap-2 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs font-medium">
                        <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('client/login/process') ?>" method="post" class="space-y-4">
                    <?= csrf_field() ?>

                    <!-- Input Group -->
                    <div class="flex flex-col gap-1.5">
                        <label for="numero_telephone" class="text-xs font-bold text-secondary ml-0.5">Numéro de téléphone</label>
                        <div class="flex items-center bg-surface-container-low border-b-2 border-outline-variant transition-all overflow-hidden rounded-t-lg input-focus-accent">
                             <input class="w-full bg-transparent border-none focus:ring-0 px-4 py-3 text-sm text-secondary placeholder:text-on-surface-variant/30 font-medium" 
                                   placeholder="033 00 000 00" 
                                   type="tel" 
                                   id="numero_telephone"
                                   name="numero_telephone" 
                                   value="<?= old('numero_telephone') ?>" 
                                   required 
                                   autocomplete="off"/>
                        </div>
                         </div>

                    <!-- Note d'information -->
                    <div class="p-3 bg-primary/5 rounded-lg flex items-start gap-2 border border-primary/10">
                        <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
                        <p class="text-[12px] text-on-surface-variant leading-normal">
                            Connexion directe via votre numéro valide sans inscription préalable.
                        </p>
                    </div>

                    <!-- Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 bg-primary rounded-full font-bold text-sm text-white shadow-md shadow-primary/10 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                            Se connecter
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Small -->
            <footer class="mt-6 pt-4 border-t border-outline-variant/30">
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
</body>

</html>