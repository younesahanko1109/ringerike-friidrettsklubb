<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $arrangement_id = $_POST['arrangement_id'] ?? null;

    try {
        // Valider at arrangement_id finnes
        $stmt = $pdo->prepare("SELECT arrangement_id FROM arrangement WHERE arrangement_id = :arrangement_id");
        $stmt->execute([':arrangement_id' => $arrangement_id]);
        if (!$stmt->fetch()) {
            $_SESSION['error'] = "Arrangement-ID $arrangement_id finnes ikke.";
            header("Location: manage_member_arrangement.php");
            exit();
        }

        // Valider at medlem_id finnes
        if (!empty($medlem_id)) {
            $stmt = $pdo->prepare("SELECT medlem_id FROM medlemmer WHERE medlem_id = :medlem_id");
            $stmt->execute([':medlem_id' => $medlem_id]);
            if (!$stmt->fetch()) {
                $_SESSION['error'] = "Medlem-ID $medlem_id finnes ikke.";
                header("Location: manage_member_arrangement.php");
                exit();
            }
        }

        if ($action === "add") {
            $sql = "INSERT INTO medlem_arrangement (medlem_id, arrangement_id)
                    VALUES (:medlem_id, :arrangement_id)";
            $params = [
                ':medlem_id' => $medlem_id,
                ':arrangement_id' => $arrangement_id
            ];
        } elseif ($action === "update" && $id) {
            $sql = "UPDATE medlem_arrangement 
                    SET medlem_id = :medlem_id, arrangement_id = :arrangement_id 
                    WHERE id = :id";
            $params = [
                ':medlem_id' => $medlem_id,
                ':arrangement_id' => $arrangement_id,
                ':id' => $id
            ];
        } elseif ($action === "delete" && $id) {
            $sql = "DELETE FROM medlem_arrangement WHERE id = :id";
            $params = [':id' => $id];
        }

        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            header("Location: manage_member_arrangement.php");
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_member_arrangement.php");
        exit();
    }
}
?>
