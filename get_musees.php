<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifie d'abord que les champs latitude/longitude existent
    $check = $pdo->query("SHOW COLUMNS FROM musee")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array("latitude", $check) || !in_array("longitude", $check)) {
        echo json_encode(["erreur" => "La table 'musee' n’a pas de champs latitude/longitude."]);
        exit;
    }

    // Récupère tous les musées avec coordonnées valides
    $sql = "
        SELECT 
            m.id_musee,
            m.nom_musee,
            m.ville,
            m.adresse,
            m.code_postal,
            m.telephone,
            m.url,
            m.latitude,
            m.longitude,
            r.nom_region,
            c.themes,
            c.label,
            ROUND(AVG(n.note_sur_10), 1) AS moyenne
        FROM musee m
        LEFT JOIN region r ON m.id_region = r.id_region
        LEFT JOIN caracteristiques c ON m.id_musee = c.id_musee
        LEFT JOIN note n ON m.id_musee = n.id_musee
        WHERE m.latitude IS NOT NULL AND m.longitude IS NOT NULL
        GROUP BY m.id_musee
        ORDER BY m.nom_musee ASC
    ";

    $stmt = $pdo->query($sql);
    $musees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$musees || count($musees) === 0) {
        echo json_encode(["message" => "Aucun musée trouvé avec coordonnées valides."]);
        exit;
    }

    echo json_encode($musees, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} 
catch (PDOException $e) {
    echo json_encode(["erreur" => $e->getMessage()]);
}
?>
