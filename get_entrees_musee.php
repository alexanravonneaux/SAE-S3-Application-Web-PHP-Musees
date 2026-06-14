<?php
header("Content-Type: application/json; charset=utf-8");
error_reporting(E_ALL);
ini_set("display_errors", 1);

$conn = new mysqli("localhost", "root", "", "musee_france");
if ($conn->connect_error) {
    echo json_encode(["error" => "Erreur de connexion BDD"]);
    exit;
}
$conn->set_charset("utf8");

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
    echo json_encode([]);
    exit;
}

$sql = "
SELECT annee, total, individuel, scolaires, groupes_hors_scolaires
FROM entree
WHERE id_musee = $id
ORDER BY annee ASC
";
$res = $conn->query($sql);

$data = [];
if ($res) {
  while ($row = $res->fetch_assoc()) {
    // ⚠️ conversion en nombres
    $row["total"] = (int)$row["total"];
    $row["individuel"] = (int)$row["individuel"];
    $row["scolaires"] = (int)$row["scolaires"];
    $row["groupes_hors_scolaires"] = (int)$row["groupes_hors_scolaires"];
    $data[] = $row;
  }
}
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
