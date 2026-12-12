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
    $trener_id = $_POST['trener_id'] ?? null;
    $gruppe_id = $_POST['gruppe_id'] ?? null;

    try {
        // Valider at gruppe_id finnes
        $stmt = $pdo->prepare("SELECT gruppe_id FROM treningsgrupper WHERE gruppe_id = :gruppe_id");
        $stmt->execute([':gruppe_id' => $gruppe_id]);
        if (!$stmt->fetch()) {
            $_SESSION['error'] = "Gruppe-ID $gruppe_id finnes ikke.";
            header("Location: manage_trener_gruppe.php");
            exit();
        }

        // Valider at trener_id finnes
        $stmt = $pdo->prepare("SELECT trener_id FROM trenere WHERE trener_id = :trener_id");
        $stmt->execute([':trener_id' => $trener_id]);
        if (!$stmt->fetch()) {
            $_SESSION['error'] = "Trener-ID $trener_id finnes ikke.";
            header("Location: manage_trener_gruppe.php");
            exit();
        }

        if ($action === "add") {
            $sql = "INSERT INTO trener_gruppe (trener_id, gruppe_id)
                    VALUES (:trener_id, :gruppe_id)";
            $params = [
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ];
        } elseif ($action === "update" && $id) {
            $sql = "UPDATE trener_gruppe 
                    SET trener_id = :trener_id, gruppe_id = :gruppe_id 
                    WHERE id = :id";
            $params = [
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id,
                ':id' => $id
            ];
        } elseif ($action === "delete" && $id) {
            $sql = "DELETE FROM trener_gruppe WHERE id = :id";
            $params = [':id' => $id];
        }

        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            header("Location: manage_trener_gruppe.php");
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_trener_gruppe.php");
        exit();
    }
}
?>
