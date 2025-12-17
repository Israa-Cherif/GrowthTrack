<?php
require 'db.php'; // connexion à MySQL

/* 1️ Récupération des données */
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$parent_email = $_POST['parent_email'];

/* 2️ Vérifier le médecin */
$stmt = $pdo->prepare("SELECT * FROM medecins WHERE email = ?");
$stmt->execute([$email]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medecin) {
    echo "
    <script>
        alert('Médecin non autorisé');
        window.location.href = 'doctor.html';
    </script>
    ";
    exit;
}

/* 3️ Vérifier le mot de passe */
if (!password_verify($mot_de_passe, $medecin['mot_de_passe'])) {
    echo "
    <script>
        alert('Mot de passe incorrect');
        window.location.href = 'doctor.html';
    </script>
    ";
    exit;
}

/* 4️ Vérifier le parent */
$stmt2 = $pdo->prepare("SELECT * FROM parents WHERE email = ?");
$stmt2->execute([$parent_email]);
$parent = $stmt2->fetch(PDO::FETCH_ASSOC);

if (!$parent) {
    echo "
    <script>
        alert('Parent introuvable');
        window.location.href = 'doctor.html';
    </script>
    ";
    exit;
}

/* 5️ Sauvegarder l’email du parent */
session_start();
$_SESSION['parent_email'] = $parent_email;

/* 6️ Redirection vers la courbe */
header("Location: chart.php");
exit;
?>
