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
    // On utilise le null coalescing operator ?? pour éviter les "undefined index"
    $nom = trim($_POST["nom_musee"] ?? '');
    $id_region = trim($_POST["id_region"] ?? '');
    $departement = trim($_POST["departement"] ?? '');
    $ville = trim($_POST["ville"] ?? '');
    $adresse = trim($_POST["adresse"] ?? '');
    $code_postal = trim($_POST["code_postal"] ?? '');
    $telephone = trim($_POST["telephone"] ?? '');
    $url = trim($_POST["url"] ?? '');
    $latitude = trim($_POST["latitude"] ?? '');
    $longitude = trim($_POST["longitude"] ?? '');

    if ($nom && $id_region && $departement && $ville && $adresse && $code_postal) {
        $stmt = $pdo->prepare("
            INSERT INTO musee (nom_musee, id_region, departement, ville, adresse, code_postal, telephone, url, latitude, longitude)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nom, $id_region, $departement, $ville, $adresse, $code_postal, $telephone, $url, $latitude, $longitude]);
        $message = "<p style='color:lime;'>✅ Musée ajouté avec succès.</p>";
    } else {
        $message = "<p style='color:red;'>⚠️ Tous les champs obligatoires doivent être remplis.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un musée</title>
    <style>
        body { background-color:#0d1b2a; color:white; font-family:'Open Sans',sans-serif; text-align:center; }
        form { background-color:#14243d; display:inline-block; padding:30px; border-radius:12px; margin-top:40px; text-align:left; }
        label { display:block; margin-top:10px; color:#f5c518; }
        input { width:100%; padding:8px; margin-top:5px; border:none; border-radius:6px; background:#1b2a41; color:white; }
        button { background:#f5c518; border:none; padding:10px 25px; border-radius:25px; cursor:pointer; font-weight:bold; margin-top:20px; width:100%; }
        button:hover { background:#e0b700; }
        a { color:#f5c518; text-decoration:none; display:block; text-align:center; margin-top:15px; }
        .container { width:400px; margin:auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏛️ Ajouter un musée</h1>
        <form method="post">
            <label>Nom du musée *</label>
            <input type="text" name="nom_musee" required>

            <label>ID Région *</label>
            <input type="number" name="id_region" required>

            <label>Département *</label>
            <input type="text" name="departement" required>

            <label>Ville *</label>
            <input type="text" name="ville" required>

            <label>Adresse *</label>
            <input type="text" name="adresse" required>

            <label>Code postal *</label>
            <input type="text" name="code_postal" required>

            <label>Téléphone</label>
            <input type="text" name="telephone">

            <label>Site web (URL)</label>
            <input type="url" name="url">

            <label>Latitude</label>
            <input type="text" name="latitude">

            <label>Longitude</label>
            <input type="text" name="longitude">

            <button type="submit">Ajouter le musée</button>
        </form>

        <?= $message ?>
        <a href="profil_admin.php">⬅ Retour au profil admin</a>
    </div>
</body>
</html>
