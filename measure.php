<?php
header('Content-Type: application/json; charset=UTF-8');
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bebe_id = $_POST['bebe_id'] ?? null;
    $taille = $_POST['taille'] ?? null;

    if ($bebe_id === null || $taille === null) {
        echo json_encode([
            "success" => false,
            "message" => "Données manquantes"
        ]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO mesures (bebe_id, date_mesure, taille_cm)
            VALUES (?, NOW(), ?)
        ");
        $stmt->execute([$bebe_id, $taille]);

        echo json_encode([
            "success" => true
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }
}
