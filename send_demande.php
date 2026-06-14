<?php
session_start();

if (!isset($_SESSION["id_utilisateur"])) {
    http_response_code(403);
    echo "Utilisateur non connecté.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_utilisateur = $_SESSION["id_utilisateur"];
    $id_admin = $_POST["admin"] ?? null;
    $nom_demande = trim($_POST["nom_demande"] ?? "");
    $message = trim($_POST["contenu"] ?? "");

    if ($nom_demande === "" || $message === "" || !$id_admin) {
        http_response_code(400);
        echo "Champs manquants.";
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $stmt = $pdo->prepare("
            INSERT INTO demande (id_utilisateur, id_administrateur, nom_demande, message_demande, date_demande, statut)
            VALUES (:id_utilisateur, :id_admin, :nom_demande, :message_demande, NOW(), 'non_lu')
        ");

        $stmt->execute([
            ':id_utilisateur' => $id_utilisateur,
            ':id_admin' => $id_admin,
            ':nom_demande' => $nom_demande,
            ':message_demande' => $message
        ]);

        http_response_code(200);
        echo "Demande enregistrée avec succès.";
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Erreur MySQL : " . htmlspecialchars($e->getMessage());
    }
} else {
    http_response_code(405);
    echo "Méthode non autorisée.";
}
?>
