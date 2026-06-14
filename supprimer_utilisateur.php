<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login_admin.php");
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: profil_admin.php");
    exit;
}

// Suppression
$stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = ?");
$stmt->execute([$id]);

header("Location: profil_admin.php");
exit;
?>
