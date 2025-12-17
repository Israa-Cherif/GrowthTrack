<?php
session_start();
require 'db.php'; // connexion à MySQL

// Vérifier qu'on a bien l'email du parent
if(!isset($_SESSION['parent_email'])){
    //isset verifie si la variable existe et non null
    die("Accès refusé. Veuillez vous connecter .");
}

$parent_email = $_SESSION['parent_email'];

// Récupérer l'enfant du parent
$stmt = $pdo->prepare("
    SELECT id, prenom_bebe, nom_bebe 
    FROM bebes 
    WHERE parent_id = (SELECT id FROM parents WHERE email = ?)
    LIMIT 1
");
$stmt->execute([$parent_email]);
$enfant = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les mesures du bébé
$mesures = [];
if($enfant){
    $stmt2 = $pdo->prepare("
        SELECT date_mesure, taille_cm 
        FROM mesures 
        WHERE bebe_id = ? 
        ORDER BY date_mesure ASC
    ");
    $stmt2->execute([$enfant['id']]);
    $mesures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}

// Convertir les mesures en JSON pour JavaScript
$mesures_json = json_encode($mesures);
$prenom_bebe = $enfant['prenom_bebe'] ?? "Bébé";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Courbe de croissance - GrowthTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="acceuil.html">🐣 GrowthTrack</a>
    <button class="btn btn-sm btn-outline-light" onclick="deconnexion()">Déconnexion</button>
  </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Courbe de croissance de <?php echo htmlspecialchars($prenom_bebe); ?></h1>
    <!--htmlspecialchars: empecher un texte d etre interprété comme du code HTML ou JavaScript-->
    <!-- Graphique -->
    <canvas id="growthChart" width="400" height="200"></canvas>
    <!--canvas: fournit une surface graphique programmable permettant de dessiner dynamiquement js-->

   
</div>

<script>
function deconnexion() {
    window.location.href = "acceuil.html"; // pour revenir à la connexion
}

// Mesures venant de PHP
const mesures = <?php echo $mesures_json; ?>;

// Préparer les données pour Chart.js
const labels = mesures.map(m => m.date_mesure);
const tailles = mesures.map(m => parseFloat(m.taille_cm));
//on sépare la liste des mesure en liste ds dates et liste des mesures
//parseFloat: transforme en nombre

// Création du graphique
const ctx = document.getElementById("growthChart").getContext("2d");
//getContext("2d"): on va dessiner en 2d
new Chart(ctx, {
    type: "line",
    data: {
        labels: labels,
        datasets: [{
            label: "Taille (cm)",
            data: tailles,
            borderColor: "#28a745",
            tension: 0.3, //arrdi la courbe, snn des segments
            pointRadius: 5
        }]
    },
    options: {
        responsive: true, //Le graph s’adapte auto à la taille de l’écran
        plugins: {
            legend: { display: true, position: "top" },
        },
        scales: {
            y: {
                beginAtZero: false,
                max: 200,
                title: { display: true, text: "Taille (cm)" },
            },
            x: {
                title: { display: true, text: "Date" },
            }
        }
    }
});
</script>

</body>
</html>
