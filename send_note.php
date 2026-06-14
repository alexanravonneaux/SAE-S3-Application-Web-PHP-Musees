<?php
session_start(); // Doit toujours être tout en haut

if (!isset($_SESSION['id_utilisateur'])) {
    echo "Non connecté";
    exit;
}

$conn = new mysqli("localhost", "root", "", "musee_france");
$conn->set_charset("utf8");

// ✅ Compatibilité PHP 5 : on évite "??"
$idMusee = isset($_POST['id']) ? intval($_POST['id']) : 0;
$note = isset($_POST['note']) ? floatval($_POST['note']) : 0;
$comment = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';
$idUser = intval($_SESSION['id_utilisateur']);

if ($idMusee <= 0 || $note < 0 || $note > 10) {
    http_response_code(400);
    echo "Note invalide";
    exit;
}

// Vérifier si l'utilisateur a déjà noté ce musée
$check = $conn->prepare("SELECT * FROM note WHERE id_utilisateur = ? AND id_musee = ?");
$check->bind_param("ii", $idUser, $idMusee);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // S’il a déjà noté, on met à jour sa note
    $stmt = $conn->prepare("UPDATE note SET note_sur_10 = ?, commentaire = ? WHERE id_utilisateur = ? AND id_musee = ?");
    $stmt->bind_param("dsii", $note, $comment, $idUser, $idMusee);
    if ($stmt->execute()) {
        echo "✅ Note mise à jour avec succès !";
    } else {
        echo "❌ Erreur lors de la mise à jour.";
    }
} else {
    // Sinon, on insère une nouvelle note
    $stmt = $conn->prepare("INSERT INTO note (id_musee, id_utilisateur, note_sur_10, commentaire) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iids", $idMusee, $idUser, $note, $comment);
    if ($stmt->execute()) {
        echo "✅ Note enregistrée avec succès !";
    } else {
        echo "❌ Erreur lors de l'enregistrement.";
    }
}

$stmt->close();
$conn->close();
?>

