<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Money - Connexion</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 360px; text-align: center; }
        .login-card h1 { color: #2c3e50; font-size: 1.8em; margin-bottom: 5px; }
        .login-card p { color: #7f8c8d; font-size: 0.9em; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 5px; color: #34495e; font-weight: bold; font-size: 0.9em; }
        input[type="text"] { width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 6px; box-sizing: border-box; font-size: 1em; transition: border 0.3s; }
        input[type="text"]:focus { border-color: #3498db; outline: none; }
        .btn-login { width: 100%; background: #3498db; color: white; border: none; padding: 12px; border-radius: 6px; font-size: 1em; font-weight: bold; cursor: pointer; transition: background 0.3s; }
        .btn-login:hover { background: #2980b9; }
        .alert { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9em; text-align: left; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>

<div class="login-card">
    <h1>Mobile Money</h1>
    <p>Accédez instantanément à votre espace</p>

    <!-- Affichage de l'erreur si préfixe invalide -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('client/login/process') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="numero_telephone">Numéro de Téléphone</label>
            <input type="text" id="numero_telephone" name="numero_telephone" placeholder="Ex: 033XXXXXXXX ou 037XXXXXXXX" value="<?= old('numero_telephone') ?>" required autocomplete="off">
        </div>
        <button type="submit" class="btn-login">Se connecter / Entrer</button>
    </form>
</div>

</body>
</html>