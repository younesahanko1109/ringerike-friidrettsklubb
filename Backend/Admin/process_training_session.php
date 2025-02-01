<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $okt_id = $_POST['okt_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $trener_id = $_POST['trener_id'] ?? null;
    $treningsgruppe = $_POST['treningsgruppe'] ?? null;
    $ukedager = $_POST['ukedager'] ?? null;
    $start_tid = $_POST['start_tid'] ?? null;
    $slutt_tid = $_POST['slutt_tid'] ?? null;
    $sted = $_POST['sted'] ?? null;

    try {
        if ($action == "add") {
            $sql = "INSERT INTO Treningsokter (medlem_id, trener_id, treningsgruppe, ukedager, start_tid, slutt_tid, sted) 
                    VALUES (:medlem_id, :trener_id, :treningsgruppe, :ukedager, :start_tid, :slutt_tid, :sted)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
                ':trener_id' => $trener_id,
                ':treningsgruppe' => $treningsgruppe,
                ':ukedager' => $ukedager,
                ':start_tid' => $start_tid,
                ':slutt_tid' => $slutt_tid,
                ':sted' => $sted,
            ]);
        } elseif ($action == "update" && $okt_id) {
            $sql = "UPDATE Treningsokter 
                    SET medlem_id = :medlem_id,
                        trener_id = :trener_id,                
                        treningsgruppe = :treningsgruppe, 
                        ukedager = :ukedager, 
                        start_tid = :start_tid, 
                        slutt_tid = :slutt_tid, 
                        sted = :sted
                    WHERE okt_id = :okt_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
                ':trener_id' => $trener_id,
                ':treningsgruppe' => $treningsgruppe,
                ':ukedager' => $ukedager,
                ':start_tid' => $start_tid,
                ':slutt_tid' => $slutt_tid,
                ':sted' => $sted,
				':okt_id' => $okt_id
            ]);
        } elseif ($action == "delete" && $okt_id) {
            $sql = "DELETE FROM Treningsokter WHERE okt_id = :okt_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':okt_id' => $okt_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_training_sessions.php");
    exit();
}
?>
