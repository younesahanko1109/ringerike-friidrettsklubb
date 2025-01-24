<?php
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $spesialitet = $_POST['spesialitet'] ?? null;
    $erfaring = $_POST['erfaring'] ?? null;

    if ($action == "add") {
        // Legg til ny trener
        $sql = "INSERT INTO Trenere (navn, epost, telefon, spesialitet, erfaring) 
                VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':spesialitet' => $spesialitet,
            ':erfaring' => $erfaring
        ]);
        echo "Trener lagt til!";
    } elseif ($action == "update" && $trener_id) {
        // Oppdater eksisterende trener
        $sql = "UPDATE Trenere 
                SET navn = :navn, epost = :epost, telefon = :telefon, spesialitet = :spesialitet, erfaring = :erfaring 
                WHERE trener_id = :trener_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':trener_id' => $trener_id,
            ':navn' => $navn,
            ':epost' => $epost,
            ':telefon' => $telefon,
            ':spesialitet' => $spesialitet,
            ':erfaring' => $erfaring
        ]);
        echo "Trener oppdatert!";
    } elseif ($action == "delete" && $trener_id) {
        // Slett trener
        $sql = "DELETE FROM Trenere WHERE trener_id = :trener_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':trener_id' => $trener_id]);
        echo "Trener slettet!";
    }
    header("Location: manage_trenere.php");
    exit();
}
?>
