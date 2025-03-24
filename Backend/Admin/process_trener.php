<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $spesialitet = $_POST['spesialitet'] ?? null;
    $erfaring = $_POST['erfaring'] ?? null;

    try {
        if ($action == "add") {
            $sql = "INSERT INTO Trenere (navn, epost, telefon, spesialitet, erfaring) 
                    VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
				':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':erfaring' => $erfaring
            ]);
        } elseif ($action == "update" && $trener_id) {
            $sql = "UPDATE Trenere 
                    SET navn = :navn, epost = :epost, telefon = :telefon, spesialitet = :spesialitet, erfaring = :erfaring 
                    WHERE trener_id = :trener_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
				':passord' => password_hash($passord, PASSWORD_DEFAULT),
				':trener_id' => $trener_id
            ]);
        } elseif ($action == "delete" && $trener_id) {
            $sql = "DELETE FROM Trenere WHERE trener_id = :trener_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':trener_id' => $trener_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_trenere.php");
    exit();
}
?>
