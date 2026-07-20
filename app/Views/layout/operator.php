<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= $this->renderSection('title') ?> - Espace Opérateur</title>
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

    <aside
        class="fixed left-0 top-0 h-full flex flex-col p-6 bg-surface-container-lowest border-r border-outline-variant shadow-sm w-64 z-50">
        <div class="mb-8 px-4">
            <h1 class="text-2xl font-bold text-primary leading-tight">Mobile Money</h1>
            <p class="text-xs text-secondary opacity-70">Espace opérateur</p>
        </div>

        <nav class="flex-grow space-y-2">


            <a href="<?= base_url('operator/operateurs') ?>" data-route="/operator/operateurs"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.854-1.107-2.34 0-3.194a4.347 4.347 0 0 1 4.198-.192L15 8.25M12 3v3m0 12v3" />
                </svg>
                <span class="text-sm font-semibold">Commissions Tiers</span>
            </a>

            <a href="<?= base_url('operator/clients-situation') ?>" data-route="/operator/clients-situation"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">groups</span>
                <span class="text-sm font-semibold">Clients</span>
            </a>
            <a href="<?= base_url('operator/prefixes') ?>" data-route="/operator/prefixes"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">dialpad</span>
                <span class="text-sm font-semibold">Préfixes</span>
            </a>
            <a href="<?= base_url('operator/baremes') ?>" data-route="/operator/baremes"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">receipt_long</span>
                <span class="text-sm font-semibold">Barèmes</span>
            </a>
            <a href="<?= base_url('operator/types') ?>" data-route="/operator/types"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">category</span>
                <span class="text-sm font-semibold">Types</span>
            </a>
            <a href="<?= base_url('operator/gains') ?>" data-route="/operator/gains"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">savings</span>
                <span class="text-sm font-semibold">Gains</span>
            </a>
            <a href="<?= base_url('operator/situation-operateurs') ?>" data-route="/operator/situation-operateurs"
                class="nav-link flex items-center gap-3 px-4 py-3 text-secondary font-medium hover:bg-surface-container-high rounded-lg transition-all duration-150 active:scale-95">
                <span class="material-symbols-outlined">account_balance_wallet</span>
                <span class="text-sm font-semibold">Situation opérateurs</span>
            </a>
        </nav>

        <div class="mt-auto px-4 pt-4 border-t border-outline-variant">
            <div
                class="p-3 bg-surface-container-low rounded-xl border border-outline-variant/50 text-xs text-secondary/80">
                <strong class="block text-secondary font-bold mb-1">Gestion opérateur</strong>
                <span>Surveillez les clients, les règles et les gains.</span>
            </div>
        </div>
    </aside>

    <main class="flex-grow ml-64 flex flex-col min-h-screen">
        <header
            class="flex justify-between items-center w-full px-10 h-20 bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
            <div class="flex items-center">
                <h2 class="text-xl font-extrabold text-secondary tracking-tight"><?= $this->renderSection('title') ?>
                </h2>
            </div>
            <div class="flex items-center gap-6">
                <span
                    class="inline-flex items-center px-4 py-2 rounded-full bg-primary-fixed text-primary font-bold text-sm">
                    <span class="material-symbols-outlined text-[18px] mr-2">support_agent</span>
                    Opérateur
                </span>
            </div>
        </header>

        <div class="p-10 space-y-6 flex-grow max-w-7xl w-full">
            <?php if (session()->getFlashdata('success')): ?>
                <div
                    class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div
                    class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <p class="m-0"><?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>

        <footer
            class="mt-auto px-10 py-4 border-t border-outline-variant flex justify-between items-center bg-surface-container-low text-xs text-on-surface-variant">
            <p>© <?= date('Y') ?> Mobile Money ETU3959 ETU4299. Tous droits réservés.</p>
            <div class="flex gap-4">
                <a class="hover:text-primary transition-colors" href="#">Conditions d'utilisation</a>
                <a class="hover:text-primary transition-colors" href="#">Politique de confidentialité</a>
            </div>
        </footer>
    </main>

    <script>
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            const route = link.getAttribute('data-route');
            if (route && currentPath.includes(route)) {
                link.classList.remove('text-secondary', 'hover:bg-surface-container-high');
                link.classList.add('text-primary', 'font-bold', 'bg-primary-fixed');
            }
        });
    </script>
</body>

</html>