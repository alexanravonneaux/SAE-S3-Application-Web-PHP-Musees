<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login_admin.php");
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $mdp = trim($_POST["mot_de_passe"]);

    if ($nom && $prenom && $email && $mdp) {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, adresse_mail, mot_de_passe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $mdp]);
        $message = "<p style='color:lime;'>✅ Utilisateur ajouté avec succès.</p>";
    } else {
        $message = "<p style='color:red;'>⚠️ Tous les champs sont obligatoires.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <style>
        body { background-color:#0d1b2a; color:white; font-family:'Open Sans',sans-serif; text-align:center; }
        form { background-color:#14243d; display:inline-block; padding:20px; border-radius:12px; margin-top:50px; }
        input { display:block; margin:10px auto; padding:8px; width:250px; border:none; border-radius:6px; background:#1b2a41; color:white; }
        button { background:#f5c518; border:none; padding:10px 25px; border-radius:25px; cursor:pointer; font-weight:bold; }
        button:hover { background:#e0b700; }
        a { color:#f5c518; text-decoration:none; display:block; margin-top:15px; }
    </style>
</head>
<body>
    <h1>➕ Ajouter un utilisateur</h1>
    <form method="post">
        <input type="text" name="nom" placeholder="Nom">
        <input type="text" name="prenom" placeholder="Prénom">
        <input type="email" name="email" placeholder="Adresse mail">
        <input type="password" name="mot_de_passe" placeholder="Mot de passe">
        <button type="submit">Ajouter</button>
    </form>
    <?= $message ?>
    <a href="profil_admin.php">⬅ Retour</a>
</body>
</html>
