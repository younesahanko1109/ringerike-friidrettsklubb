<?php
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $betaling_id = $_POST['betaling_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $belop = $_POST['belop'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $type = $_POST['type'] ?? null;
    $status = $_POST['status'] ?? null;
    $referansenummer = $_POST['referansenummer'] ?? null;

    if ($action == "add") {
        // Legg til ny betaling
        $sql = "INSERT INTO betalinger (medlem_id, belop, dato, type, status, referansenummer)
                VALUES (:medlem_id, :belop, :dato, :type, :status, :referansenummer)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':medlem_id' => $medlem_id,
            ':belop' => $belop,
            ':dato' => $dato,
            ':type' => $type,
            ':status' => $status,
            ':referansenummer' => $referansenummer
        ]);
        echo "Betaling lagt til!";
    } elseif ($action == "update" && $betaling_id) {
        // Oppdater betaling
        $sql = "UPDATE betalinger 
                SET medlem_id = :medlem_id, belop = :belop, dato = :dato, 
                    type = :type, status = :status, referansenummer = :referansenummer
                WHERE betaling_id = :betaling_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':medlem_id' => $medlem_id,
            ':belop' => $belop,
            ':dato' => $dato,
            ':type' => $type,
            ':status' => $status,
            ':referansenummer' => $referansenummer,
            ':betaling_id' => $betaling_id
        ]);
        echo "Betaling oppdatert!";
    } elseif ($action == "delete" && $betaling_id) {
        // Slett betaling
        $sql = "DELETE FROM betalinger WHERE betaling_id = :betaling_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':betaling_id' => $betaling_id]);
        echo "Betaling slettet!";
    }

    header("Location: manage_payments.php");
    exit();
}
?>
