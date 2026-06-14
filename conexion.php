<?php
// ===============================
// Fichier : conexion.php
// ===============================
// Connexion à la base MySQL

$host = "localhost";
$dbname = "musee_france";
$username = "root"; // 🔹 change si besoin
$password = "";     // 🔹 ajoute ton mot de passe MySQL si nécessaire

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<h3 style='color:red; text-align:center;'>❌ Erreur de connexion à la base de données : " . $e->getMessage() . "</h3>");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MuséaFrance - Connexion</title>

    <!-- 🔗 Lien vers le fichier CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Polices Google -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <h1>Bienvenue sur <span class="gold">MuséaFrance</span></h1>
        <p class="subtitle">Explorez, découvrez et partagez le patrimoine culturel français.</p>
    </header>

    <main>
        <div class="buttons">
            <a href="accueil_admin.php" class="btn guest">Visiter en tant qu’invité</a>
            <a href="login_utilisateur.php" class="btn user">Connexion utilisateur</a>
            <a href="login_admin.php" class="btn admin">Connexion administrateur</a>
        </div>

        <p class="register">
            Pas encore inscrit ? <a href="inscription_utilisateur.php">Créer un compte utilisateur</a>
        </p>
    </main>

    <footer>
        <p>© 2025 MuséaFrance — Projet BUT SD2</p>
    </footer>
</body>
</html>
