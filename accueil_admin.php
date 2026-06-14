<?php
session_start();

// ==========================
// Connexion à la base MySQL
// ==========================
$host = 'localhost';
$db = 'musee_france';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>Erreur BDD : " . htmlspecialchars($e->getMessage()) . "</h3>");
}

// ==========================
// Requêtes statistiques
// ==========================
$totalMusees = $pdo->query("SELECT COUNT(*) FROM musee")->fetchColumn();
$totalRegions = $pdo->query("SELECT COUNT(*) FROM region")->fetchColumn();
$totalVisiteurs = $pdo->query("SELECT SUM(total) FROM entree WHERE annee = (SELECT MAX(annee) FROM entree)")->fetchColumn();

$graphRegions = $pdo->query("
    SELECT r.nom_region, COUNT(m.id_musee) AS total_musees
    FROM musee m
    JOIN region r ON m.id_region = r.id_region
    GROUP BY r.nom_region
    ORDER BY total_musees DESC
    LIMIT 7
")->fetchAll();

$graphEvolution = $pdo->query("
    SELECT annee, SUM(total) AS total_national
    FROM entree
    WHERE annee > 0
    GROUP BY annee
    ORDER BY annee ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MuséaFrance - Accueil Administrateur</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            margin: 0;
            background-color: #0d1b2a;
            color: #f4f4f4;
        }

        /* === NAVBAR === */
        nav {
            background-color: #091425;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
        }
        nav h2 {
            font-family: 'Playfair Display', serif;
            color: #f5c518;
            margin: 0;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
        }
        nav a {
            color: #f4f4f4;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        nav a:hover {
            color: #f5c518;
        }
        nav a.active {
            color: #f5c518;
            border-bottom: 2px solid #f5c518;
            padding-bottom: 3px;
        }

        /* === HERO === */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('musee_fond.jpg') center/cover no-repeat;
            text-align: center;
            color: white;
            padding: 150px 20px;
        }
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3em;
        }
        .hero .btn {
            margin-top: 30px;
            display: inline-block;
            background-color: #f5c518;
            color: #0d1b2a;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
        }
        .hero .btn:hover {
            background-color: #e0b700;
        }

        /* === SECTIONS === */
        section {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }
        h2 {
            font-family: 'Playfair Display', serif;
            color: #f5c518;
            text-align: center;
            margin-bottom: 40px;
        }

        /* === À PROPOS === */
        .a-propos {
            display: flex;
            align-items: center;
            justify-content: space-around;
            flex-wrap: wrap;
        }
        .a-propos img {
            width: 420px;
            border-radius: 12px;
        }
        .a-propos div {
            width: 500px;
            font-size: 1.1em;
        }

        /* === CHIFFRES === */
        .stats {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
        }
        .stat-box {
            background-color: #14243d;
            border-left: 5px solid #f5c518;
            border-radius: 10px;
            padding: 25px 40px;
            text-align: center;
            font-size: 1.3em;
            width: 250px;
        }
        .stat-box strong {
            color: #f5c518;
            font-size: 1.6em;
        }

        /* === GRAPHIQUES === */
        .graph-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 60px;
            margin-top: 60px;
        }
        canvas {
            background-color: #14243d;
            border-radius: 12px;
            padding: 20px;
        }

        /* === FOOTER === */
        footer {
            text-align: center;
            background-color: #0b1623;
            padding: 20px;
            margin-top: 80px;
            color: #aaa;
        }
    </style>
</head>

<body>

    <!-- === NAVBAR === -->
    <nav>
        <h2>MuséaFrance</h2>
        <ul>
            <li><a href="accueil_admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'accueil_admin.php' ? 'active' : '' ?>">Accueil</a></li>
            <li><a href="maps.php" class="<?= basename($_SERVER['PHP_SELF']) == 'maps.php' ? 'active' : '' ?>">Carte</a></li>
            <li>
  <a href="<?php 
      if (!isset($_SESSION['role'])) {
          // 🔹 Visiteur non connecté
          echo 'profil_invite.php'; 
      } elseif ($_SESSION['role'] === 'admin') {
          // 🔹 Administrateur
          echo 'profil_admin.php'; 
      } elseif ($_SESSION['role'] === 'utilisateur') {
          // 🔹 Utilisateur connecté
          echo 'profil_utilisateur.php'; 
      } else {
          // 🔹 Sécurité (au cas où)
          echo 'profil_invite.php'; 
      }
  ?>" 
  class="<?= in_array(basename($_SERVER['PHP_SELF']), ['profil_admin.php', 'profil_utilisateur.php', 'profil_invite.php']) ? 'active' : '' ?>">
    Profil
  </a>
</li>

        </ul>
    </nav>

    <!-- === HERO === -->
    <div class="hero">
        <h1>Découvrez les Musées de France</h1>
        <p>Explorez, découvrez et partagez le patrimoine culturel français.</p>
        <a href="maps.php" class="btn">Explorer les musées</a>
    </div>

    <!-- === À PROPOS === -->
    <section>
        <h2>À Propos du Projet</h2>
        <div class="a-propos">
            <img src="musee.jpg" alt="musee d'orsay">
            <div>
                <p>
                    Ce site vous permet de consulter les données officielles des musées de France,
                    d’accéder à leurs informations, de visualiser les statistiques de fréquentation,
                    et de partager vos avis en tant que visiteur.
                </p>
                <p>Notre mission : valoriser la richesse culturelle et patrimoniale de la France à travers ses musées.</p>
            </div>
        </div>
    </section>

    <!-- === STATS === -->
    <section>
        <h2>Quelques chiffres</h2>
        <div class="stats">
            <div class="stat-box">
                <strong><?= number_format($totalMusees) ?></strong><br>musées enregistrés
            </div>
            <div class="stat-box">
                <strong><?= number_format($totalRegions) ?></strong><br>régions couvertes
            </div>
            <div class="stat-box">
                <strong><?= number_format($totalVisiteurs) ?></strong><br>visiteurs (dernière année)
            </div>
        </div>
    </section>

    <!-- === GRAPHIQUES === -->
    <section>
        <h2>Statistiques Nationales</h2>
        <div class="graph-container">
            <canvas id="regionsChart" width="450" height="350"></canvas>
            <canvas id="evolutionChart" width="450" height="350"></canvas>
        </div>
    </section>

    <!-- === FOOTER === -->
    <footer>
        © 2025 MuséaFrance — Tous droits réservés
    </footer>

    <!-- === JAVASCRIPT === -->
    <script>
        // Evite de recharger la page si on clique sur le lien actuel
        document.querySelectorAll("nav a").forEach(link => {
            link.addEventListener("click", (e) => {
                if (window.location.pathname.endsWith(link.getAttribute("href"))) {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        // --- Graphique des Régions ---
        const regionsData = {
            labels: <?= json_encode(array_column($graphRegions, 'nom_region')) ?>,
            datasets: [{
                label: 'Nombre de musées',
                data: <?= json_encode(array_column($graphRegions, 'total_musees')) ?>,
                backgroundColor: '#f5c518'
            }]
        };
        new Chart(document.getElementById('regionsChart'), {
            type: 'bar',
            data: regionsData,
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // --- Graphique d'évolution ---
        const evolutionData = {
            labels: <?= json_encode(array_column($graphEvolution, 'annee')) ?>,
            datasets: [{
                label: 'Visiteurs nationaux',
                data: <?= json_encode(array_column($graphEvolution, 'total_national')) ?>,
                borderColor: '#f5c518',
                backgroundColor: '#f5c51844',
                fill: true,
                tension: 0.3
            }]
        };
        new Chart(document.getElementById('evolutionChart'), {
            type: 'line',
            data: evolutionData,
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</body>
</html>

