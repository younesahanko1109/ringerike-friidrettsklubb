<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $betaling_id = $_POST['betaling_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $belop = $_POST['belop'] ?? null;
    $betalingsfrist = $_POST['betalingsfrist'] ?? null;
    $status = $_POST['status'] ?? null;
    $kid_nr = $_POST['kid_nr'] ?? null;
    $kontonummer = $_POST['kontonummer'] ?? null;

    try {
        // Finn medlemskapstype hvis medlem_id er angitt
        $medlemskapstype = null;
        if (!empty($medlem_id)) {
            $stmt = $pdo->prepare("SELECT medlemskapstype FROM medlemmer WHERE medlem_id = :medlem_id");
            $stmt->execute([':medlem_id' => $medlem_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$result) {
                $_SESSION['error'] = "Medlem-ID $medlem_id finnes ikke.";
                header("Location: manage_payments.php");
                exit();
            }
            $medlemskapstype = $result['medlemskapstype'];
        }

        if ($action === "add") {
            $sql = "INSERT INTO betalinger (medlem_id, medlemskapstype, belop, betalingsfrist, status, kid_nr, kontonummer)
                    VALUES (:medlem_id, :medlemskapstype, :belop, :betalingsfrist, :status, :kid_nr, :kontonummer)";
        } elseif ($action === "update" && $betaling_id) {
            $sql = "UPDATE betalinger 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, belop = :belop, betalingsfrist = :betalingsfrist, 
                        status = :status, kid_nr = :kid_nr, kontonummer = :kontonummer
                    WHERE betaling_id = :betaling_id";
        } elseif ($action === "delete" && $betaling_id) {
            $sql = "DELETE FROM betalinger WHERE betaling_id = :betaling_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':betaling_id' => $betaling_id]);
            header("Location: manage_payments.php");
            exit();
        }

        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $params = [
                ':medlem_id' => !empty($medlem_id) ? $medlem_id : null,
                ':medlemskapstype' => $medlemskapstype,
                ':belop' => $belop,
                ':betalingsfrist' => $betalingsfrist,
                ':status' => $status,
                ':kid_nr' => $kid_nr,
                ':kontonummer' => $kontonummer
            ];
            if ($action === "update") {
                $params[':betaling_id'] = $betaling_id;
            }

            $stmt->execute($params);
            header("Location: manage_payments.php");
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_payments.php");
        exit();
    }
}
?>
