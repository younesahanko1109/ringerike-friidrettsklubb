<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $ny_gruppe_id = $_POST['ny_gruppe_id'] ?? null; // Brukes for update

    try {
        if ($action == "add" && $trener_id && $gruppe_id) {
            // Legg til trener i treningsgruppe
            $sql = "INSERT INTO Trener_Gruppe (trener_id, gruppe_id) VALUES (:trener_id, :gruppe_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);

        } elseif ($action == "update" && $trener_id && $gruppe_id && $ny_gruppe_id) {
            // Oppdater trenerens gruppe
            $sql = "UPDATE Trener_Gruppe 
                    SET gruppe_id = :ny_gruppe_id 
                    WHERE trener_id = :trener_id AND gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':ny_gruppe_id' => $ny_gruppe_id,
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);

        } elseif ($action == "delete" && $trener_id && $gruppe_id) {
            // Fjern trener fra treningsgruppe
            $sql = "DELETE FROM Trener_Gruppe WHERE trener_id = :trener_id AND gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_trener_gruppe.php");
    exit();
}
?>
