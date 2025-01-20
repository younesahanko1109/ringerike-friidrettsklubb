<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bruker_id = $_POST['bruker_id'];
    $belop = $_POST['belop'];
    $dato = $_POST['dato'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $referansenummer = $_POST['referansenummer'];

    $sql = "INSERT INTO Betalinger (bruker_id, belop, dato, type, status, referansenummer) 
            VALUES (:bruker_id, :belop, :dato, :type, :status, :referansenummer)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':bruker_id' => $bruker_id,
            ':belop' => $belop,
            ':dato' => $dato,
            ':type' => $type,
            ':status' => $status,
            ':referansenummer' => $referansenummer
        ]);
        echo "Betaling lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
