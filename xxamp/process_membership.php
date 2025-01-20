<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $pris = $_POST['pris'];
    $beskrivelse = $_POST['beskrivelse'];

    $sql = "INSERT INTO Medlemskap (type, pris, beskrivelse) VALUES (:type, :pris, :beskrivelse)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':type' => $type,
            ':pris' => $pris,
            ':beskrivelse' => $beskrivelse
        ]);
        echo "Medlemskap lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
