<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= $this->renderSection('title') ?> - Espace Mobile Money</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#D80064",
                        "secondary": "#1E293B",
                        "background": "#F8FAFC",
                        "surface": "#FFFFFF",
                        "outline-variant": "#e3bdc4",
                        "on-surface-variant": "#5b3f45",
                        "primary-fixed": "#ffd9e0",
                        "primary-fixed-dim": "#ffb1c2",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "surface-container-low": "#f2f4f6",
                        "on-secondary-fixed-variant": "#3c475a",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "on-tertiary": "#ffffff",
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F8FAFC;
            color: #191C1E;
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        <?= $this->renderSection('style') ?>
    </style>
</head>

<body class="flex min-h-screen">

    <!-- Barre latérale de navigation -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col p-6 bg-surface-container-lowest border-r border-outline-variant shadow-sm w-64 z-50">
        <div class="mb-8 px-4">
            <h1 class="text-2xl font-bold text-primary leading-tight">Mobile Money</h1>
            <p class="text-xs text-secondary opacity-70">Bienvenue dans votre espace client</p>
        </div>

        <nav class="flex-grow space-y-2">
            <a href="<?= base_url('client/epargne') ?>" data-route="/client/epargne"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="account_balance_wallet">account_balance_wallet</span>
                <span class="text-sm font-semibold">Mon Epargne</span>
            </a>
            <a href="<?= base_url('client/dashboard') ?>" data-route="/client/dashboard"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="account_balance_wallet">account_balance_wallet</span>
                <span class="text-sm font-semibold">Voir le solde</span>
            </a>
            <a href="<?= base_url('client/depot') ?>" data-route="/client/depot"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                <span class="text-sm font-semibold">Faire un dépôt</span>
            </a>
            <a href="<?= base_url('client/retrait') ?>" data-route="/client/retrait"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                <span class="text-sm font-semibold">Faire un retrait</span>
            </a>
            <a href="<?= base_url('client/transfert') ?>" data-route="/client/transfert"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="send">send</span>
                <span class="text-sm font-semibold">Faire un transfert</span>
            </a>
            <a href="<?= base_url('client/transfert-multiple') ?>" data-route="/client/transfert-multiple"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="group_add">group_add</span>
                <span class="text-sm font-semibold">Transfert multiple</span>
            </a>
            <a href="<?= base_url('client/historique') ?>" data-route="/client/historique"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined" data-icon="history">history</span>
                <span class="text-sm font-semibold">Voir l'historique</span>
            </a>


        </nav>

        <div class="mt-auto px-4 pt-4 border-t border-outline-variant">
            <div
                class="p-3 bg-surface-container-low rounded-xl border border-outline-variant/50 text-xs text-secondary/80">
                <strong class="block text-secondary font-bold mb-1">Besoin d’aide ?</strong>
                <span>Votre espace reste simple, rapide et sécurisé.</span>
            </div>
        </div>
    </aside>

    <!-- Zone d'affichage du contenu -->
    <main class="flex-grow ml-64 flex flex-col min-h-screen">

        <!-- TopAppBar -->
        <header
            class="flex justify-between items-center w-full px-10 h-20 bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
            <div class="flex items-center">
                <h2 class="text-xl font-extrabold text-secondary tracking-tight"><?= $this->renderSection('title') ?>
                </h2>
            </div>
            <div class="flex items-center gap-6">
                <span
                    class="inline-flex items-center px-4 py-2 rounded-full bg-primary-fixed text-primary font-bold text-sm">
                    <span class="material-symbols-outlined text-[18px] mr-2">smartphone</span>
                    <?= esc(session()->get('client_numero')) ?>
                </span>
                <div class="h-8 w-px bg-outline-variant"></div>
                <a href="<?= base_url('client/logout') ?>"
                    class="text-sm font-semibold text-on-surface-variant hover:text-primary transition-colors duration-200">
                    Déconnexion
                </a>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="p-10 space-y-6 flex-grow max-w-7xl w-full">
            <!-- Messages Flash -->
            <?php if (session()->getFlashdata('success')): ?>
                <div
                    class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div
                    class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Contenu dynamique injecté -->
            <?= $this->renderSection('content') ?>
        </div>

        <!-- Pied de page -->
        <footer
            class="mt-auto px-10 py-4 border-t border-outline-variant flex justify-between items-center bg-surface-container-low text-xs text-on-surface-variant">
            <p>© <?= date('Y') ?> Mobile Money by ETU3959 ETU4299. Tous droits réservés.</p>
            <div class="flex gap-4">
                <a class="hover:text-primary transition-colors" href="#">Conditions d'utilisation</a>
                <a class="hover:text-primary transition-colors" href="#">Politique de confidentialité</a>
            </div>
        </footer>
    </main>

    <script>
        // Gestion des classes actives sur la barre de navigation
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            const route = link.getAttribute('data-route');
            if (route && currentPath == route) {
                link.classList.remove('text-secondary', 'hover:bg-surface-container-high');
                link.classList.add('text-primary', 'font-bold', 'bg-primary-fixed');
            }
        });
    </script>
</body>

</html>