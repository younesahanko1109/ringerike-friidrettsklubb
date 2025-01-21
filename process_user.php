<?php
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $navn = $_POST['navn'];
    $epost = $_POST['epost'];
    $telefon = $_POST['telefon'];
    $medlemskapstype = $_POST['medlemskapstype'];
    $pris = $_POST['pris'];
    $beskrivelse = !empty($_POST['beskrivelse']) ? $_POST['beskrivelse'] : null;

    $sql = "INSERT INTO Medlemmer (navn, epost, telefon, medlemskapstype, pris, beskrivelse) 
            VALUES (:navn, :epost, :telefon, :medlemskapstype, :pris, :beskrivelse)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':medlemskapstype' => $medlemskapstype,
            ':pris' => $pris,
            ':beskrivelse' => $beskrivelse
        ]);
        echo "Medlem lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
