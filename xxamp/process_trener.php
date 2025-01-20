<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $navn = $_POST['navn'];
    $epost = $_POST['epost'];
    $telefon = $_POST['telefon'];
    $spesialitet = $_POST['spesialitet'];
    $erfaring = !empty($_POST['erfaring']) ? $_POST['erfaring'] : null;

    $sql = "INSERT INTO trenere (navn, epost, telefon, spesialitet, erfaring) 
            VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':spesialitet' => $spesialitet,
            ':erfaring' => $erfaring
        ]);
        echo "Trener lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
