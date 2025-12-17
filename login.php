<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM parents WHERE email = ?");
    $stmt->execute([$email]);
    $parent = $stmt->fetch(PDO::FETCH_ASSOC);
    //fetch:recupere une seule ligne
    //PDO::FETCH_ASSOC : tableau associatif
    //donc si email et mdp existe: parent:tableau, snn parent:false

    /*if ($parent && password_verify($mot_de_passe, $parent['mot_de_passe'])) {
        //password_verify : compare le mdp saisie et le mdp haché
        session_start(); //obg, active les sessions php
        //permet de stocker et récupérer des données
        $_SESSION['parent_id'] = $parent['id'];
        $_SESSION['parent_email'] = $parent['email'];
        //ces données restenr dispo sur tous les pages
        header("Location: measure.html"); // page suivante
        exit;*/
        if ($parent && password_verify($mot_de_passe, $parent['mot_de_passe'])) {
            session_start(); 
            $_SESSION['parent_id'] = $parent['id'];
            $_SESSION['parent_email'] = $parent['email'];
        
            // Récupérer le bébé associé au parent
            $stmt2 = $pdo->prepare("SELECT id, prenom_bebe FROM bebes WHERE parent_id = ? LIMIT 1");
            $stmt2->execute([$parent['id']]);
            $bebe = $stmt2->fetch(PDO::FETCH_ASSOC);
        
            // Stocker les infos dans le localStorage via JS et rediriger
            echo "
            <script>
                localStorage.setItem('current_parent_email', '". $parent['email'] ."');
                localStorage.setItem('current_bebe_id', '". $bebe['id'] ."');
                localStorage.setItem('current_bebe_nom', '". addslashes($bebe['prenom_bebe']) ."');
                window.location.href = 'measure.html';
            </script>
            ";
            exit;
        
    } else {
        echo "
            <script>
                alert('Email ou mot de passe incorrect')
                window.location.href = 'login.html';
            </script>
        ";
    }
}
?>
