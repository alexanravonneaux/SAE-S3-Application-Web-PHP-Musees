<?php
session_start();

// ---------------------------
// Paramètres de connexion BDD
// ---------------------------
$host = "localhost";
$dbname = "musee_france";
$db_user = "root";
$db_pass = ""; // ajoute ton mot de passe MySQL si besoin

$message = "";
$mail = "";

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("<h3 style='color:red; text-align:center;'>Erreur de connexion à la base : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

// 🔹 Si l'admin est déjà connecté, rediriger
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: profil_admin.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = isset($_POST['adresse_mail']) ? trim($_POST['adresse_mail']) : '';
    $mot_de_passe = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

    if ($mail === '' || $mot_de_passe === '') {
        $message = "<p class='error'>⚠️ Veuillez remplir tous les champs.</p>";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM administrateur WHERE adresse_mail = ?");
        $stmt->execute([$mail]);
        $admin = $stmt->fetch();

        if (!$admin) {
            $message = "<p class='error'>❌ Adresse e-mail incorrecte.</p>";
        } elseif (!isset($admin['mot_de_passe'])) {
            $message = "<p class='error'>❌ La colonne 'mot_de_passe' est introuvable dans la table administrateur.</p>";
        } elseif ($mot_de_passe !== $admin['mot_de_passe']) {
            $message = "<p class='error'>❌ Mot de passe incorrect.</p>";
        } else {
            // ✅ Connexion réussie
            $_SESSION['role'] = 'admin';
            $_SESSION['id_admin'] = $admin['id_administrateur'];
            $_SESSION['nom'] = $admin['nom'] ?? '';
            $_SESSION['prenom'] = $admin['prenom'] ?? '';
            $_SESSION['adresse_mail'] = $admin['adresse_mail'] ?? '';

            header('Location: profil_admin.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion administrateur - MuséaFrance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><span class="gold">Connexion Administrateur</span> - MuséaFrance</h1>
        <p class="subtitle">Accédez à l’espace de gestion du site.</p>
    </header>

    <main>
        <form method="post" class="form-container" novalidate>
            <label for="adresse_mail">Adresse e-mail :</label>
            <input type="email" id="adresse_mail" name="adresse_mail" placeholder="admin@museafrance.fr" required
                   value="<?= htmlspecialchars($mail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="********" required>

            <button type="submit" class="btn admin">Se connecter</button>
        </form>

        <div class="message">
            <?= $message ?>
        </div>

        <p class="register">
            Retour à <a href="conexion.php">l'accueil</a>
        </p>
    </main>

    <footer>
        <p>© 2025 MuséaFrance — Espace Administrateur</p>
    </footer>
</body>
</html>
