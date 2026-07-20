<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        .form-group { margin-bottom: 15px; }
        .error-msg { color: #dc3545; font-size: 0.85rem; margin-top: 5px; height: 18px; }
        .server-alert { color: white; background-color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px; display: none; }
    </style>
</head>
<body>

    <h2>Connexion</h2>
    
    <!-- Zone d'erreur globale (Serveur / Réseau) -->
    <div id="server-error" class="server-alert"></div>

    <form id="loginForm" action="<?= base_url('/login') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email">Email :</label><br>
            <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
            <div id="error-email" class="error-msg"></div>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe :</label><br>
            <input type="password" id="password" name="password" required>
            <div id="error-password" class="error-msg"></div>
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <script>
    const form = document.getElementById('loginForm');
    const serverError = document.getElementById('server-error');
    let isVerified = false;

    form.addEventListener('submit', async function(e) {
        if (isVerified) return;

        e.preventDefault();
        
        // Réinitialisation de toutes les zones d'erreur
        serverError.style.display = 'none';
        serverError.innerText = '';
        document.querySelectorAll('.error-msg').forEach(div => div.innerText = '');

    

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            // Si le serveur répond avec un code d'erreur (ex: 500 Erreur Interne ou 404)
            if (!response.ok) {
                throw new Error("Erreur serveur (" + response.status + "). Veuillez réessayer plus tard.");
            }

            const result = await response.json();

            if (result.success) {
                isVerified = true; 
                form.requestSubmit(); // Envoi final standard
            } else {
                // Affiche le message précisément sous le champ ciblé ('email' ou 'password')
                const targetDiv = document.getElementById('error-' + result.target);
                if (targetDiv) {
                    targetDiv.innerText = result.message;
                }
            }

        } catch (error) {
            // Intercepte les pannes de réseau, crashs de base de données SQLite ou php.ini mal configuré
            serverError.innerText = error.message || "Impossible de joindre le serveur pour le moment.";
            serverError.style.display = 'block';
        }
    });
    </script>
</body>
</html>