<?php
// ===============================
// Fichier : inscription_utilisateur.php
// ===============================

// Connexion à la base de données
$host = "localhost";
$dbname = "musee_france";
$username = "root";
$password = "";

$message = "";

// Connexion PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<h3 style='color:red; text-align:center;'>❌ Erreur BDD : " . $e->getMessage() . "</h3>");
}

// Lorsqu'on envoie le formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $mail = trim($_POST["adresse_mail"]);
    $mot_de_passe = trim($_POST["mot_de_passe"]);

    // Vérification des champs
    if (!empty($nom) && !empty($prenom) && !empty($mail) && !empty($mot_de_passe)) {

        // Vérifie si l'adresse e-mail existe déjà
        $check = $pdo->prepare("SELECT * FROM utilisateur WHERE adresse_mail = ?");
        $check->execute([$mail]);

        if ($check->rowCount() > 0) {
            $message = "<p class='error'>❌ Cet e-mail est déjà utilisé.</p>";
        } else {
            // Enregistre le mot de passe tel quel (non chiffré)
            $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, adresse_mail, mot_de_passe) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $mail, $mot_de_passe]);

            $message = "<p class='success'>✅ Inscription réussie ! Vous pouvez maintenant vous connecter.</p>";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - MuséaFrance</title>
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
        .success {
            color: #00ff99;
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
        <h1>Créer un compte MuséaFrance</h1>
        <p>Rejoignez notre plateforme pour découvrir et explorer les musées de France.</p>
    </header>

    <main>
        <form method="POST" class="form-container">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom" required>

            <label for="adresse_mail">Adresse e-mail :</label>
            <input type="email" name="adresse_mail" id="adresse_mail" placeholder="exemple@mail.com" required>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="********" required>

            <button type="submit">S'inscrire</button>

            <?= $message ?>
        </form>

        <p class="register">
            Déjà un compte ? <a href="login_utilisateur.php">Connectez-vous ici</a>
        </p>
    </main>

    <footer style="text-align:center; margin-top:40px; color:#aaa;">
        © 2025 MuséaFrance — Projet BUT SD2
    </footer>
</body>
</html>
