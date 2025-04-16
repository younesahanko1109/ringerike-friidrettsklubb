<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $betaling_id = $_POST['betaling_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $belop = $_POST['belop'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $status = $_POST['status'] ?? null;
    $referansenummer = $_POST['referansenummer'] ?? null;
	$kontonummer = $_POST['kontonummer'] ?? null;

    try {
        // 🔍 Hent medlemskapstype fra Medlemmer-tabellen
        $stmt = $pdo->prepare("SELECT medlemskapstype FROM Medlemmer WHERE medlem_id = :medlem_id");
        $stmt->execute([':medlem_id' => $medlem_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new Exception("Fant ikke medlem med ID $medlem_id.");
        }

        $medlemskapstype = $result['medlemskapstype'];

        if ($action === "add") {
            $sql = "INSERT INTO betalinger (medlem_id, medlemskapstype, belop, dato, status, referansenummer, kontonummer)
                    VALUES (:medlem_id, :medlemskapstype, :belop, :dato, :status, :referansenummerm, :kontonummer)";
        } elseif ($action === "update" && $betaling_id) {
            $sql = "UPDATE betalinger 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, belop = :belop, dato = :dato, 
                        status = :status, referansenummer = :referansenummer, kontonummer = :kontonummer
                    WHERE betaling_id = :betaling_id";
        } elseif ($action === "delete" && $betaling_id) {
            $sql = "DELETE FROM betalinger WHERE betaling_id = :betaling_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':betaling_id' => $betaling_id]);
            ob_end_clean();
            header("Location: manage_payments.php");
            exit();
        }

        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $params = [
                ':medlem_id' => $medlem_id,
                ':medlemskapstype' => $medlemskapstype,
                ':belop' => $belop,
                ':dato' => $dato,
                ':status' => $status,
                ':referansenummer' => $referansenummer,
				':kontonummer' => $kontonummer
            ];
            if ($action === "update") {
                $params[':betaling_id'] = $betaling_id;
            }
            $stmt->execute($params);
        }

    } catch (Exception $e) {
        error_log("Feil i betaling: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_payments.php");
    exit();
}
?>
