<?php
session_start();

// ===============================
// Connexion à la base MySQL
// ===============================
$host = 'localhost';
$db = 'musee_france';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red; text-align:center;'>Erreur BDD : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

// ===============================
// Vérification du formulaire
// ===============================
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mail = trim($_POST["adresse_mail"]);
    $mot_de_passe = trim($_POST["mot_de_passe"]);

    if (!empty($mail) && !empty($mot_de_passe)) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE adresse_mail = ?");
        $stmt->execute([$mail]);
        $user = $stmt->fetch();

        if (!$user) {
            $message = "<p class='error'>❌ Adresse e-mail inconnue.</p>";
        } elseif ($mot_de_passe !== $user["mot_de_passe"]) {
            $message = "<p class='error'>❌ Mot de passe incorrect.</p>";
        } else {
            // ✅ Connexion réussie — on remplit les variables de session
            $_SESSION["role"] = "utilisateur";
            $_SESSION["id_utilisateur"] = $user["id_utilisateur"]; // 🔹 très important
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["prenom"] = $user["prenom"];

            // 🔁 Redirection vers l’accueil utilisateur
            header("Location: accueil_admin.php");
            exit();
        }
    } else {
        $message = "<p class='error'>⚠️ Veuillez remplir tous les champs.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Utilisateur - MuséaFrance</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d1b2a;
            color: white;
            font-family: 'Open Sans', sans-serif;
            margin: 0;
        }
        header {
            text-align: center;
            padding: 50px 20px 10px 20px;
        }
        header h1 {
            font-family: 'Playfair Display', serif;
            color: #f5c518;
        }
        .form-container {
            max-width: 400px;
            background-color: #14243d;
            padding: 30px;
            border-radius: 12px;
            margin: 60px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: none;
            border-radius: 6px;
            background-color: #1c2d4a;
            color: white;
        }
        input:focus {
            outline: 2px solid #f5c518;
        }
        button {
            background-color: #f5c518;
            color: #0d1b2a;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 25px;
            width: 100%;
        }
        button:hover {
            background-color: #e0b700;
        }
        .error {
            color: #ff4d4d;
            text-align: center;
            margin-top: 15px;
        }
        .register {
            text-align: center;
            margin-top: 20px;
        }
        .register a {
            color: #f5c518;
            text-decoration: none;
        }
        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <header>
        <h1>Connexion Utilisateur</h1>
        <p>Connectez-vous pour accéder à votre espace personnel sur <strong>MuséaFrance</strong>.</p>
    </header>

    <main>
        <form method="POST" class="form-container">
            <label for="adresse_mail">Adresse e-mail :</label>
            <input type="email" id="adresse_mail" name="adresse_mail" placeholder="exemple@mail.com" required>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="********" required>

            <button type="submit">Se connecter</button>

            <?= $message ?>
        </form>

        <p class="register">
            Pas encore de compte ? <a href="inscription_utilisateur.php">Créer un compte</a>
        </p>
    </main>

    <footer style="text-align:center; margin-top:40px; color:#aaa;">
        © 2025 MuséaFrance — Projet BUT SD2
    </footer>
</body>
</html>
