<?php
session_start();
header('Content-Type: application/json');
$pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "");

if (!isset($_SESSION["role"]) || $_SESSION["role"] == "invite") {
    echo json_encode(["message" => "⚠️ Vous devez être connecté pour noter ce musée. 
        <a href='login_utilisateur.php' style='color:#f5c518;'>Créer un compte</a> ou 
        <a href='login_utilisateur.php' style='color:#f5c518;'>Se connecter</a>."]);
    exit;
}

$id_musee = intval($_POST['id']);
$note = intval($_POST['note']);
$commentaire = trim($_POST['commentaire']);
$id_user = $_SESSION['id_utilisateur'] ?? 0;

$sql = "INSERT INTO note (id_musee, id_utilisateur, note_sur_10, commentaire)
        VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_musee, $id_user, $note * 2, $commentaire]); // note *2 pour avoir /10

echo json_encode(["message" => "✅ Merci pour votre avis !"]);
?>
