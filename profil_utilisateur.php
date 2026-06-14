<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "utilisateur") {
    header("Location: profil_invite.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "");
$id_user = $_SESSION["id_utilisateur"];

// 🔹 Infos utilisateur
$stmt = $pdo->prepare("SELECT nom, prenom, adresse_mail FROM utilisateur WHERE id_utilisateur = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch();

// 🔹 Historique d’avis
$sql = "SELECT m.nom_musee, n.note_sur_10, n.commentaire
        FROM note n
        JOIN musee m ON n.id_musee = m.id_musee
        WHERE n.id_utilisateur = ?
        ORDER BY n.id_note DESC";
$historique = $pdo->prepare($sql);
$historique->execute([$id_user]);
$avis = $historique->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil utilisateur - MuséaFrance</title>
    <style>
        :root { --gold: #f5c518; --bg: #0d1b2a; --panel: #14243d; }
        body { background-color: var(--bg); color: white; font-family: 'Open Sans', sans-serif; margin: 0; }
        header { background-color: var(--panel); padding: 20px; border-bottom: 2px solid var(--gold); text-align: center; }
        header h1 { color: var(--gold); margin: 0; }
        nav { display: flex; justify-content: center; background-color: #0b1220; padding: 10px; border-bottom: 1px solid var(--gold); gap: 30px; }
        nav a { color: white; text-decoration: none; font-weight: bold; transition: 0.3s; }
        nav a:hover { color: var(--gold); }
        main { width: 80%; margin: 30px auto; }
        .infos, .historique, .demande { background-color: var(--panel); padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        h2 { color: var(--gold); }
        .btn { background-color: var(--gold); color: #0d1b2a; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; }
        .btn:hover { background-color: #e0b700; }
        table { width: 100%; border-collapse: collapse; color: white; }
        th, td { border-bottom: 1px solid #333; padding: 8px; text-align: left; }
        input, select, textarea { width: 100%; padding: 8px; border-radius: 6px; border: none; margin-bottom: 10px; }
        label { font-weight: bold; color: var(--gold); }
    </style>
</head>
<body>

<!-- 🔹 Bandeau supérieur -->
<header>
    <h1>Profil de <?= htmlspecialchars($user["prenom"]) ?> <?= htmlspecialchars($user["nom"]) ?></h1>
</header>

<!-- 🔹 Barre de navigation -->
<nav>
    <a href="accueil_admin.php">Accueil</a>
    <a href="maps.php">Carte</a>
    <a href="<?php 
        echo isset($_SESSION['role']) && $_SESSION['role'] === 'admin' 
            ? 'profil_admin.php' 
            : (isset($_SESSION['role']) && $_SESSION['role'] === 'utilisateur' 
                ? 'profil_utilisateur.php' 
                : 'profil_invite.php');
    ?>">Profil</a>
</nav>

<!-- 🔹 Contenu principal -->
<main>
    <!-- 🔸 Infos utilisateur -->
    <div class="infos">
        <h2>Mes informations</h2>
        <p><b>Nom :</b> <?= htmlspecialchars($user["nom"]) ?><br>
        <b>Prénom :</b> <?= htmlspecialchars($user["prenom"]) ?><br>
        <b>Adresse mail :</b> <?= htmlspecialchars($user["adresse_mail"]) ?></p>
    </div>

    <!-- 🔸 Historique d'avis -->
    <div class="historique">
        <h2>Mon historique d’avis</h2>
        <?php if (count($avis) > 0): ?>
        <table>
            <tr><th>Musée</th><th>Note /10</th><th>Commentaire</th></tr>
            <?php foreach ($avis as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a["nom_musee"]) ?></td>
                    <td><?= htmlspecialchars($a["note_sur_10"]) ?></td>
                    <td><?= htmlspecialchars($a["commentaire"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?><p>Aucun avis pour le moment.</p><?php endif; ?>
    </div>

    <!-- 🔸 Envoi de demande -->
    <div class="demande">
        <h2>Faire une demande à l’administrateur</h2>

        <form id="formDemande">
            <label for="nom_demande">Objet de la demande :</label>
            <input type="text" id="nom_demande" name="nom_demande" placeholder="Ex : Problème de connexion" required>

            <label for="contenu">Message :</label>
            <textarea id="contenu" name="contenu" placeholder="Décrivez votre demande..." required style="height:80px;"></textarea>

            <label for="admin">Destinataire :</label>
            <select id="admin" name="admin" required>
                <option value="">-- Choisir un administrateur --</option>
                <?php
                // 🔹 Charger la liste des administrateurs
                $admins = $pdo->query("SELECT id_administrateur, nom, prenom FROM administrateur")->fetchAll();
                foreach ($admins as $a) {
                    echo "<option value='{$a['id_administrateur']}'>" . htmlspecialchars($a['prenom'] . " " . $a['nom']) . "</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn">Envoyer la demande</button>
        </form>

        <!-- ✅ Notification -->
        <div id="notif" style="
            display:none;
            position:fixed;
            top:30px;
            right:30px;
            background-color:#14243d;
            color:#00ff88;
            border:2px solid #00ff88;
            border-radius:10px;
            padding:15px 25px;
            box-shadow:0 0 10px #00ff88;
            z-index:1000;
            font-weight:bold;
        ">
            ✅ Votre demande a bien été envoyée à l’administrateur.
        </div>
    </div>
</main>

<!-- 🔹 Script JS -->
<script>
document.getElementById("formDemande").addEventListener("submit", async function(e) {
    e.preventDefault();

    const nom = document.getElementById("nom_demande").value.trim();
    const contenu = document.getElementById("contenu").value.trim();
    const admin = document.getElementById("admin").value;

    if (!nom || !contenu || !admin) {
        alert("⚠️ Veuillez remplir tous les champs avant d’envoyer.");
        return;
    }

    const response = await fetch("send_demande.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            nom_demande: nom,
            contenu: contenu,
            admin: admin
        })
    });

    if (response.ok) {
        const notif = document.getElementById("notif");
        notif.style.display = "block";
        document.getElementById("formDemande").reset();
        setTimeout(() => notif.style.display = "none", 3000);
    } else {
        alert("❌ Erreur lors de l’envoi de la demande.");
    }
});
</script>

</body>
</html>
