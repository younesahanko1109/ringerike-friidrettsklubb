<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $navn = $_POST['navn'];
    $epost = $_POST['epost'];
    $telefon = $_POST['telefon'];
    $medlemskapstype = $_POST['medlemskapstype'];

    $sql = "INSERT INTO Brukere (navn, epost, telefon, medlemskapstype) VALUES (:navn, :epost, :telefon, :medlemskapstype)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':medlemskapstype' => $medlemskapstype
        ]);
        echo "Bruker lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
