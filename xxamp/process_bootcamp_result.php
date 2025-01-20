<?php
require 'db_connection_ringerikefik.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bruker_id = $_POST['bruker_id'];
    $navn = $_POST['navn'];
    $dato = $_POST['dato'];
    $sted = $_POST['sted'];
    $intensitet = !empty($_POST['intensitet']) ? $_POST['intensitet'] : null;
    $ovelse = !empty($_POST['ovelse']) ? $_POST['ovelse'] : null;
    $prestasjon = !empty($_POST['prestasjon']) ? $_POST['prestasjon'] : null;

    $sql = "INSERT INTO bootcampresultater (bruker_id, navn, dato, sted, intensitet, øvelse, prestasjon)
            VALUES (:bruker_id, :navn, :dato, :sted, :intensitet, :ovelse, :prestasjon)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':bruker_id' => $bruker_id,
            ':navn' => $navn,
            ':dato' => $dato,
            ':sted' => $sted,
            ':intensitet' => $intensitet,
            ':ovelse' => $ovelse,
            ':prestasjon' => $prestasjon
        ]);
        echo "Friidrettsresultat lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
