<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Espace Mobile Money</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --bg-light: #f4f6f9;
            --text-dark: #333;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-light);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Barre supérieure (Navbar) */
        .navbar {
            background-color: var(--primary);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar .brand {
            font-size: 1.4em;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar .phone-badge {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }

        .btn-logout {
            background-color: var(--accent);
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: bold;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background-color: #c0392b;
        }

        /* Conteneur principal avec Navigation Intégrée */
        .main-container {
            display: flex;
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            box-sizing: border-box;
        }

        /* Menu de Navigation */
        .sidebar {
            width: 260px;
            background-color: white;
            border-right: 1px solid #e0e0e0;
            padding: 20px 10px;
            box-sizing: border-box;
        }

        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link:hover {
            background-color: #ecf0f1;
            color: var(--secondary);
        }

        /* Classe active pour la page courante */
        .nav-link.active {
            background-color: #e8f4fd;
            color: var(--secondary);
            font-weight: bold;
            border-left: 4px solid var(--secondary);
        }

        /* Zone de contenu dynamique */
        .content {
            flex: 1;
            padding: 30px;
            box-sizing: border-box;
        }

        /* Notifications Flash */
        .alert-flash {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success { background-color: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .alert-error { background-color: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }

        /* Responsive Design pour Mobile */
        @media (max-width: 768px) {
            .main-container { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #e0e0e0; padding: 10px; }
            .nav-list { display: flex; flex-wrap: wrap; gap: 5px; justify-content: space-around; }
            .nav-link { padding: 8px 12px; font-size: 0.9em; text-align: center; }
            .content { padding: 15px; }
        }
        <?= $this->renderSection('style') ?>
    </style>
</head>
<body>

    <!-- Barre supérieure de contrôle -->
    <nav class="navbar">
        <div class="brand">Wallet Client</div>
        <div class="user-info">
            <span class="phone-badge">📱 <?= esc(session()->get('client_numero')) ?></span>
            <a href="<?= base_url('client/logout') ?>" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <!-- Zone principale : Menu + Contenu -->
    <div class="main-container">
        <aside class="sidebar">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="<?= base_url('client/dashboard') ?>" class="nav-link">voir le solde</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('client/depot') ?>" class="nav-link">faire un dépôt</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('client/retrait') ?>" class="nav-link">faire un retrait</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('client/transfert') ?>" class="nav-link">faire un transfert</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('client/historique') ?>" class="nav-link">voir les historiques</a>
                </li>
            </ul>
        </aside>

        <main class="content">
            <!-- Gestion globale des messages de notifications instantanées -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-flash alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-flash alert-error"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <!-- Point d'injection des futures vues -->
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- Script simple pour marquer l'onglet actif en fonction de l'URL -->
    <script>
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>