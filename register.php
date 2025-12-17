<?php
require 'db.php'; // connexion à MySQL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //récupérer les données
    $nom_parent = $_POST['nom_parent'];
    $prenom_parent = $_POST['prenom_parent'];
    $email = $_POST['email'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    //
    $nom_bebe = $_POST['nom_bebe'];
    $prenom_bebe = $_POST['prenom_bebe'];
    $date_naissance = $_POST['date_naissance'];

    try {
        // Vérifier si email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM parents WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            echo "
            <script>
                alert('Email déjà utilisé!');
                window.location.href = 'register.html';
            </script>
            ";
            exit;
        }

        // Insérer parent
        $stmt = $pdo->prepare("INSERT INTO parents (email, nom_parent, prenom_parent, mot_de_passe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$email, $nom_parent, $prenom_parent, $mot_de_passe]);
        $parent_id = $pdo->lastInsertId();

        // Insérer bébé
        $stmt = $pdo->prepare("INSERT INTO bebes (nom_bebe, prenom_bebe, date_naissance, parent_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom_bebe, $prenom_bebe, $date_naissance, $parent_id]);

        echo "
        <script>
            alert('Inscription réussie !');
            window.location.href = 'login.html';
        </script>
        ";

    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}
?>
?>
