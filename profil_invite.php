<?php
session_start();
$_SESSION["role"] = "invite";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil invité - MuséaFrance</title>
    <style>
        body {
            background-color: #0d1b2a;
            color: white;
            font-family: 'Open Sans', sans-serif;
            margin: 0;
        }
        header {
            background-color: #14243d;
            text-align: center;
            padding: 20px;
            border-bottom: 2px solid #f5c518;
        }
        header h1 { color: #f5c518; }
        main {
            text-align: center;
            margin-top: 100px;
        }
        .btn {
            display: inline-block;
            margin: 15px;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn.login { background-color: #f5c518; color: #0d1b2a; }
        .btn.login:hover { background-color: #e0b700; }
        .btn.register { border: 2px solid #f5c518; color: #f5c518; }
        .btn.register:hover { background-color: #f5c518; color: #0d1b2a; }
    </style>
</head>
<body>
<header>
    <h1>Profil invité</h1>
</header>

<main>
    <p>Bienvenue sur MuséaFrance !</p>
    <p>Pour accéder à toutes les fonctionnalités, veuillez vous connecter ou créer un compte.</p>
    <a href="login_utilisateur.php" class="btn login">Se connecter</a>
    <a href="inscription_utilisateur.php" class="btn register">Créer un compte</a>
</main>
</body>
</html>
