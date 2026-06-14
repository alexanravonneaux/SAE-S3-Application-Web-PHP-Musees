<?php
session_start();

// Vérification du rôle
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login_admin.php");
    exit;
}

// Connexion à la base
try {
    $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>Erreur de connexion : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

// Récupération infos admin
$id_admin = $_SESSION["id_admin"];
$stmt = $pdo->prepare("SELECT nom, prenom, adresse_mail FROM administrateur WHERE id_administrateur = ?");
$stmt->execute([$id_admin]);
$admin = $stmt->fetch();

// Récupération des utilisateurs
$utilisateurs = $pdo->query("SELECT id_utilisateur, nom, prenom, adresse_mail FROM utilisateur ORDER BY id_utilisateur DESC")->fetchAll();

// Récupération des musées (⚙️ correction : la colonne 'ville' existe, pas 'commune')
$musees = $pdo->query("
    SELECT id_musee, nom_musee, ville AS commune, departement
    FROM musee
    ORDER BY id_musee DESC
")->fetchAll();

// Récupération des demandes utilisateurs
$demandes = $pdo->query("
    SELECT d.id_demande, u.nom, u.prenom, d.message_demande, d.date_demande, d.statut
    FROM demande d
    JOIN utilisateur u ON d.id_utilisateur = u.id_utilisateur
    ORDER BY d.id_demande DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Administrateur - MuséaFrance</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d1b2a;
            color: white;
            font-family: 'Open Sans', sans-serif;
            margin: 0;
        }
        header {
            background-color: #14243d;
            border-bottom: 2px solid #f5c518;
            text-align: center;
            padding: 20px;
        }
        header h1 { color: #f5c518; }
        nav {
            background-color: #1b2a41;
            text-align: center;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        nav a:hover { color: #f5c518; }
        main { width: 90%; margin: 30px auto; }
        .section {
            background-color: #14243d;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        h2 { color: #f5c518; }
        table {
            width: 100%;
            border-collapse: collapse;
            color: white;
        }
        th, td {
            border-bottom: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        .btn {
            background-color: #f5c518;
            color: #0d1b2a;
            padding: 6px 12px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            margin-right: 5px;
        }
        .btn:hover { background-color: #e0b700; }
        .btn-danger {
            background-color: #ff4d4d;
            color: white;
        }
        .btn-danger:hover { background-color: #e03a3a; }
        footer {
            text-align: center;
            padding: 15px;
            background-color: #14243d;
            border-top: 2px solid #f5c518;
            color: #ccc;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>Espace Administrateur</h1>
</header>

<nav>
    <a href="accueil_admin.php">🏠 Accueil</a>
    <a href="maps.php">🗺️ Carte</a>
    <a href="profil_admin.php">👤 Profil</a>
    <a href="conexion.php">🚪 Déconnexion</a>
</nav>

<main>
    <!-- Informations Admin -->
    <div class="section">
        <h2>Mes informations</h2>
        <?php if ($admin): ?>
            <p><b>Nom :</b> <?= htmlspecialchars($admin["nom"]) ?><br>
            <b>Prénom :</b> <?= htmlspecialchars($admin["prenom"]) ?><br>
            <b>Email :</b> <?= htmlspecialchars($admin["adresse_mail"]) ?></p>
        <?php else: ?>
            <p style="color:#ff4d4d;">Erreur : informations administrateur introuvables.</p>
        <?php endif; ?>
    </div>

    <!-- Gestion des utilisateurs -->
    <div class="section">
        <h2>👥 Gestion des utilisateurs</h2>
        <a href="ajouter_utilisateur.php" class="btn">➕ Ajouter un utilisateur</a>
        <?php if (count($utilisateurs)): ?>
        <table>
            <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Actions</th></tr>
            <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><?= $u["id_utilisateur"] ?></td>
                    <td><?= htmlspecialchars($u["nom"]) ?></td>
                    <td><?= htmlspecialchars($u["prenom"]) ?></td>
                    <td><?= htmlspecialchars($u["adresse_mail"]) ?></td>
                    <td>
                        <a href="modifier_utilisateur.php?id=<?= $u["id_utilisateur"] ?>" class="btn">✏️ Modifier</a>
                        <a href="supprimer_utilisateur.php?id=<?= $u["id_utilisateur"] ?>" class="btn btn-danger" onclick="return confirm('Supprimer cet utilisateur ?');">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?><p>Aucun utilisateur enregistré.</p><?php endif; ?>
    </div>

    <!-- Gestion des musées -->
    <div class="section">
        <h2>🏛️ Gestion des musées</h2>
        <a href="ajouter_musee.php" class="btn">➕ Ajouter un musée</a>
        <?php if (count($musees)): ?>
        <table>
            <tr><th>ID</th><th>Nom du musée</th><th>Ville</th><th>Département</th><th>Actions</th></tr>
            <?php foreach ($musees as $m): ?>
                <tr>
                    <td><?= $m["id_musee"] ?></td>
                    <td><?= htmlspecialchars($m["nom_musee"]) ?></td>
                    <td><?= htmlspecialchars($m["commune"]) ?></td>
                    <td><?= htmlspecialchars($m["departement"]) ?></td>
                    <td>
                        <a href="modifier_musee.php?id=<?= $m["id_musee"] ?>" class="btn">✏️ Modifier</a>
                        <a href="supprimer_musee.php?id=<?= $m["id_musee"] ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce musée ?');">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?><p>Aucun musée enregistré.</p><?php endif; ?>
    </div>

    <!-- Demandes des utilisateurs -->
    <div class="section">
        <h2>📨 Demandes des utilisateurs</h2>
        <?php if (count($demandes)): ?>
        <table>
            <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Message</th><th>Date</th><th>Statut</th></tr>
            <?php foreach ($demandes as $d): ?>
                <tr>
                    <td><?= $d["id_demande"] ?></td>
                    <td><?= htmlspecialchars($d["nom"]) ?></td>
                    <td><?= htmlspecialchars($d["prenom"]) ?></td>
                    <td><?= htmlspecialchars($d["message_demande"]) ?></td>
                    <td><?= htmlspecialchars($d["date_demande"]) ?></td>
                    <td><?= htmlspecialchars($d["statut"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?><p>Aucune demande pour le moment.</p><?php endif; ?>
    </div>
</main>

<footer>
    © 2025 MuséaFrance — Espace Administrateur
</footer>

</body>
</html>

