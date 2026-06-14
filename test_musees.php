<?php
header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=musee_france;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Connexion OK\n\n";

    $sql = "SELECT id_musee, nom_musee, latitude, longitude FROM musee LIMIT 5";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($rows)) {
        echo "⚠️ Aucun musée trouvé dans la table 'musee'.\n";
    } else {
        echo "Voici quelques musées :\n";
        print_r($rows);
    }
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>
