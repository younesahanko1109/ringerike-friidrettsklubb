<?php
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bruker_id = $_POST['bruker_id'];
    $trener_id = $_POST['trener_id'];
    $treningsgruppe = $_POST['treningsgruppe'];
    $ukedager = $_POST['ukedager'];
    $start_tid = $_POST['start_tid'];
    $slutt_tid = $_POST['slutt_tid'];
    $sted = $_POST['sted'];

    $sql = "INSERT INTO treningsøkter (bruker_id, trener_id, treningsgruppe, ukedager, start_tid, slutt_tid, sted) 
            VALUES (:bruker_id, :trener_id, :treningsgruppe, :ukedager, :start_tid, :slutt_tid, :sted)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':bruker_id' => $bruker_id,
            ':trener_id' => $trener_id,
            ':treningsgruppe' => $treningsgruppe,
            ':ukedager' => $ukedager,
            ':start_tid' => $start_tid,
            ':slutt_tid' => $slutt_tid,
            ':sted' => $sted
        ]);
        echo "Treningsøkt lagt til!";
    } catch (PDOException $e) {
        echo "Feil: " . $e->getMessage();
    }
}
?>
