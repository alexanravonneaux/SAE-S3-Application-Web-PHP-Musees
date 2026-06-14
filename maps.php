<?php
session_start();
$conn = new mysqli("localhost", "root", "", "musee_france");
$conn->set_charset("utf8");

// --- Données des musées ---
$query = "
SELECT m.id_musee, m.nom_musee, m.ville, m.departement, m.adresse, m.code_postal, 
       m.telephone, m.url, m.latitude, m.longitude, r.nom_region AS region,
       c.themes, c.histoire, c.annee_creation, 
       ROUND(AVG(n.note_sur_10), 1) AS note_moyenne
FROM musee m
LEFT JOIN region r ON m.id_region = r.id_region
LEFT JOIN caracteristiques c ON m.id_musee = c.id_musee
LEFT JOIN note n ON m.id_musee = n.id_musee
GROUP BY m.id_musee";
$musees = $conn->query($query);

// --- Évolution nationale ---
$nat = $conn->query("
SELECT annee, SUM(total) AS total_national
FROM entree
GROUP BY annee
ORDER BY annee ASC
");

// --- Déconnexion ---
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: maps.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Carte des Musées de France</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{--gold:#FFD34E;--bg:#0d1720;--panel:#101a25;}
body{margin:0;font-family:"Segoe UI",sans-serif;background-color:var(--bg);color:white;overflow:hidden;}
header{display:flex;justify-content:space-between;align-items:center;background-color:#0b1220;color:var(--gold);padding:15px 25px;font-size:1.4em;font-weight:bold;border-bottom:2px solid var(--gold);}
header .user-area button,header .user-area a{background-color:var(--gold);border:none;padding:6px 12px;margin-left:8px;border-radius:5px;cursor:pointer;font-size:0.9em;color:black;text-decoration:none;}
header .user-area button:hover,header .user-area a:hover{background-color:#e4c03e;}
nav{display:flex;justify-content:center;background-color:#0b1220;padding:8px;gap:30px;border-bottom:1px solid var(--gold);}
nav a{color:white;text-decoration:none;font-weight:bold;transition:0.3s;}
nav a:hover{color:var(--gold);}
main{display:flex;height:calc(100vh - 150px);}
#map{flex:3;height:100%;}
aside{flex:1.4;background-color:var(--panel);padding:15px;overflow-y:auto;border-left:2px solid var(--gold);}
select{background-color:var(--gold);color:black;border:none;padding:5px 10px;border-radius:5px;margin:5px;font-weight:bold;}
.graph{background-color:#13202d;border-radius:10px;padding:10px;margin-bottom:15px;box-shadow:0 0 10px rgba(241,196,15,0.2);}
textarea,input[type=number]{width:95%;border-radius:5px;border:none;padding:5px;margin-top:5px;font-size:1em;}
button{background-color:var(--gold);border:none;padding:8px 12px;border-radius:6px;cursor:pointer;font-weight:bold;margin-top:8px;}
button:hover{background-color:#e4c03e;}
</style>
</head>
<body>

<header>
  <div>🏛️ MuséaFrance</div>
  <div class="user-area">
    <?php if (!isset($_SESSION['role'])): ?>
      <a href="conexion.php">Se connecter</a>
      <a href="inscription_utilisateur.php">S'inscrire</a>
    <?php else: ?>
      <span>
        <?php 
          $prenom = $_SESSION['prenom'] ?? '';
          $nom = $_SESSION['nom'] ?? '';
          echo htmlspecialchars(trim("$prenom $nom"));
        ?>
      </span>
      <form method="post" action="" style="display:inline;">
        <button type="submit" name="logout">Se déconnecter</button>
      </form>
    <?php endif; ?>
  </div>
</header>

<nav>
  <a href="accueil_admin.php">Accueil</a>
  <a href="maps.php">Carte</a>
  <a href="<?php 
    if (!isset($_SESSION['role'])) echo 'profil_invite.php';
    elseif ($_SESSION['role'] === 'admin') echo 'profil_admin.php';
    elseif ($_SESSION['role'] === 'utilisateur') echo 'profil_utilisateur.php';
    else echo 'profil_invite.php';
  ?>">Profil</a>
</nav>

<section style="text-align:center;padding:10px;">
  <select id="regionFilter"><option value="Toutes">Région : Toutes</option></select>
  <select id="departementFilter"><option value="Tous">Département : Tous</option></select>
  <select id="themeFilter"><option value="Tous">Thème : Tous</option></select>
  <select id="anneeFilter"><option value="Toutes">Année : Toutes</option></select>
  <select id="noteFilter"><option value="Toutes">Note : Toutes</option></select>
</section>

<main>
  <div id="map"></div>
  <aside id="details">
    <p>Cliquez sur un musée pour voir les détails.</p>
    <div id="museumInfo"></div>
    <div id="graphZone">
      <div class="graph"><canvas id="graphMusee"></canvas></div>
      <div class="graph"><canvas id="graphComparaison"></canvas></div>
      <div class="graph"><canvas id="graphTypes"></canvas></div>
    </div>
  </aside>
</main>

<script>
const MUSEES = <?php $m=[]; while($r=$musees->fetch_assoc()) $m[]=$r; echo json_encode($m,JSON_UNESCAPED_UNICODE);?>;
const EVOL_NAT = <?php $n=[]; while($r=$nat->fetch_assoc()) $n[]=$r; echo json_encode($n,JSON_UNESCAPED_UNICODE);?>;
const USER_CONNECTED = <?php echo isset($_SESSION['role'])?'true':'false';?>;

const map = L.map('map').setView([46.6,2.5],6);
L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
const cluster = L.markerClusterGroup(); map.addLayer(cluster);

MUSEES.forEach(m => m.theme_clean = !m.themes ? "AUTRE" : m.themes.replace(/\(.*?\)/g,"").split(/[:;]/)[0].trim().toUpperCase());

function rebuildMarkers(){
  cluster.clearLayers();
  MUSEES.forEach(m=>{
    if(!m.latitude||!m.longitude)return;
    const marker=L.marker([m.latitude,m.longitude]);
    marker.bindPopup(`<b>${m.nom_musee}</b><br>${m.ville||""} (${m.departement||""})<br>⭐ ${m.note_moyenne?m.note_moyenne+'/10':'Pas noté'}`);
    marker.on('click',()=>showInfo(m));
    cluster.addLayer(marker);
  });
}
rebuildMarkers();

let chart1,chart2,chart3;

function showInfo(m){
  const info=document.getElementById('museumInfo');
  info.innerHTML=`
    <h2 style="color:var(--gold)">${m.nom_musee}</h2>
    <p><b>Ville :</b> ${m.ville||'—'} (${m.departement||'—'}) — ${m.region||'—'}</p>
    <p><b>Adresse :</b> ${m.adresse||'—'}, ${m.code_postal||''}</p>
    <p><b>Téléphone :</b> ${m.telephone||'—'}</p>
    ${m.url?`<p><b>Site web :</b> <a href="https://${m.url}" target="_blank" style="color:var(--gold)">🌐 ${m.url}</a></p>`:''}
    <p><b>Thème :</b> ${m.theme_clean||'—'}</p>
    <p><b>Année de création :</b> ${m.annee_creation||'—'}</p>
    <p><b>Note moyenne :</b> ${m.note_moyenne?m.note_moyenne+'/10':'Pas encore noté'}</p>
    ${m.histoire?`<p><b>Histoire :</b><br>${m.histoire}</p>`:''}
    <button onclick="loadMusee(${m.id_musee},'${m.nom_musee.replace(/'/g,"\\'")}')" class="btnVoir">📊 Voir les graphiques</button>
    ${USER_CONNECTED?
    `<div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--gold)">
      <h3 style="color:var(--gold)">Donnez votre avis</h3>
      <label>Note sur 10 :</label><br><input type="number" id="noteInput" min="0" max="10"><br>
      <label>Commentaire :</label><br><textarea id="commentInput" rows="3"></textarea><br>
      <button onclick="sendNote(${m.id_musee})">Envoyer</button>
    </div>`:
    `<p style="color:gray;margin-top:10px"><i>Connectez-vous pour noter et commenter.</i></p>`}
  `;
}

function sendNote(id){
  const note = document.getElementById('noteInput').value;
  const com = document.getElementById('commentInput').value;
  fetch('send_note.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `id=${id}&note=${note}&commentaire=${encodeURIComponent(com)}`,
    credentials: 'include'
  })
  .then(r => r.text())
  .then(t => alert(t))
  .catch(err => alert("Erreur : " + err));
}

// 🔹 Graphiques
function loadMusee(id, titre) {
  fetch("get_entrees_musee.php?id=" + id)
    .then(r => r.json())
    .then(rows => {
      if (!rows || !rows.length) return alert("Aucune donnée trouvée pour ce musée !");
      [chart1, chart2, chart3].forEach(ch => ch && ch.destroy());

      const labels = rows.map(r => r.annee);
      const total = rows.map(r => +r.total);
      const indiv = rows.map(r => +r.individuel);
      const scol = rows.map(r => +r.scolaires);
      const group = rows.map(r => +r.groupes_hors_scolaires);

      const ctx1=document.getElementById("graphMusee").getContext("2d");
      chart1=new Chart(ctx1,{type:'line',data:{labels,datasets:[{label:"Visiteurs",data:total,borderColor:"#FFD34E",fill:true}]},options:{plugins:{title:{display:true,text:"Évolution des visites - "+titre,color:"#fff"}}}});

      const nat={};EVOL_NAT.forEach(r=>nat[r.annee]=+r.total_national);
      const ctx2=document.getElementById("graphComparaison").getContext("2d");
      chart2=new Chart(ctx2,{type:'bar',data:{labels,datasets:[
        {label:"Musée",data:total,backgroundColor:"#FFD34E"},
        {label:"Moyenne nationale",data:labels.map(a=>nat[a]/MUSEES.length||0),backgroundColor:"#2980B9"}
      ]},options:{plugins:{title:{display:true,text:"Comparaison nationale",color:"#fff"}}}});

      const ctx3=document.getElementById("graphTypes").getContext("2d");
      chart3=new Chart(ctx3,{type:'bar',data:{labels,datasets:[
        {label:"Individuels",data:indiv,backgroundColor:"#3498DB",stack:'visiteurs'},
        {label:"Scolaires",data:scol,backgroundColor:"#E67E22",stack:'visiteurs'},
        {label:"Groupes",data:group,backgroundColor:"#1ABC9C",stack:'visiteurs'}
      ]},options:{plugins:{title:{display:true,text:"Répartition des visiteurs",color:"#fff"}},scales:{x:{stacked:true},y:{stacked:true}}}});
    });
}
</script>
</body>
</html>


