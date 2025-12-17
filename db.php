<?php
$host = "localhost";
$dbname = "growthtrack";
$user = "root";      // par défaut XAMPP
$pass = "";          // par défaut XAMPP
$port = 3307; 

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    //PDO(PHP Data Objects):interface pour communiquer avec la base de donnée
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
?>
