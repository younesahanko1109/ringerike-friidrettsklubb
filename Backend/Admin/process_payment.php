<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $betaling_id = $_POST['betaling_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
	$medlemskapstype = $_POST['medlemskapstype'] ?? null;,
    $belop = $_POST['belop'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $status = $_POST['status'] ?? null;
    $referansenummer = $_POST['referansenummer'] ?? null;

    try {
        if ($action == "add") {
            $sql = "INSERT INTO betalinger (medlem_id, medlemskapstype, belop, dato, status, referansenummer)
                    VALUES (:medlem_id, :medlemskapstype, :belop, :dato, :status, :referansenummer)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
				':medlemskapstype' => $medlemskapstype,
                ':belop' => $belop,
                ':dato' => $dato,
                ':status' => $status,
                ':referansenummer' => $referansenummer
            ]);
        } elseif ($action == "update" && $betaling_id) {
            $sql = "UPDATE betalinger 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, belop = :belop, dato = :dato, 
                         status = :status, referansenummer = :referansenummer
                    WHERE betaling_id = :betaling_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
				':medlemskapstype' => $medlemskapstype,
                ':belop' => $belop,
                ':dato' => $dato,
                ':status' => $status,
                ':referansenummer' => $referansenummer,
                ':betaling_id' => $betaling_id
            ]);
        } elseif ($action == "delete" && $betaling_id) {
            $sql = "DELETE FROM betalinger WHERE betaling_id = :betaling_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':betaling_id' => $betaling_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_payments.php");
    exit();
}
?>
