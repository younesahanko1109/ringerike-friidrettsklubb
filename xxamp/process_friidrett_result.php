<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bruker_id = $_POST['bruker_id'];
    $navn = $_POST['navn'];
    $dato = $_POST['dato'];
    $sted = $_POST['sted'];
    $ovelse = $_POST['ovelse'];
    $distanse = !empty($_POST['distanse']) ? $_POST['distanse'] : null;
    $startnummer = !empty($_POST['startnummer']) ? $_POST['startnummer'] : null;
    $resultat = !empty($_POST['resultat']) ? $_POST['resultat'] : null;
    $plassering = !empty($_POST['plassering']) ? $_POST['plassering'] : null;

    $sql = "INSERT INTO friidrettresultater (bruker_id, navn, dato, sted, øvelse, distanse, startnummer, resultat, plassering)
            VALUES (:bruker_id, :navn, :dato, :sted, :ovelse, :distanse, :startnummer, :resultat, :plassering)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':bruker_id' => $bruker_id,
            ':navn' => $navn,
            ':dato' => $dato,
            ':sted' => $sted,
            ':ovelse' => $ovelse,
            ':distanse' => $distanse,
            ':startnummer' => $startnummer,
            ':resultat' => $resultat,
            ':plassering' => $plassering
        ]);
        echo "Resultat lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
