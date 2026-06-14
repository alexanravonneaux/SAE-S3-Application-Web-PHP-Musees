<?php
header('Content-Type: application/json');
$pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "");

$id = intval($_GET['id']);

$sql = "
SELECT 
    m.nom_musee, 
    m.adresse, 
    m.ville, 
    m.telephone,
    ROUND(AVG(n.note_sur_10),1) AS moyenne
FROM musee m
LEFT JOIN note n ON m.id_musee = n.id_musee
WHERE m.id_musee = ?
GROUP BY m.id_musee;
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$info = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode(["info" => $info]);
?>
