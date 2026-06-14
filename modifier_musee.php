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

$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: profil_admin.php");
    exit;
}

// Récupération du musée
$stmt = $pdo->prepare("SELECT * FROM musee WHERE id_musee = ?");
$stmt->execute([$id]);
$musee = $stmt->fetch();

if (!$musee) {
    die("<p style='color:red;text-align:center;'>Musée introuvable.</p>");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom_musee"]);
    $ville = trim($_POST["ville"]);
    $departement = trim($_POST["departement"]);

    if ($nom && $ville && $departement) {
        $stmt = $pdo->prepare("UPDATE musee SET nom_musee = ?, ville = ?, departement = ? WHERE id_musee = ?");
        $stmt->execute([$nom, $ville, $departement, $id]);
        $message = "<p style='color:lime;'>✅ Musée modifié avec succès.</p>";
    } else {
        $message = "<p style='color:red;'>⚠️ Tous les champs sont obligatoires.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un musée</title>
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
    <h1>✏️ Modifier un musée</h1>
    <form method="post">
        <input type="text" name="nom_musee" value="<?= htmlspecialchars($musee["nom_musee"]) ?>" placeholder="Nom du musée">
        <input type="text" name="ville" value="<?= htmlspecialchars($musee["ville"]) ?>" placeholder="Ville">
        <input type="text" name="departement" value="<?= htmlspecialchars($musee["departement"]) ?>" placeholder="Département">
        <button type="submit">Enregistrer</button>
    </form>
    <?= $message ?>
    <a href="profil_admin.php">⬅ Retour</a>
</body>
</html>
