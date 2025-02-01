<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $medlem_id = $_POST['medlem_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;
    $pris = $_POST['pris'] ?? null;
    $beskrivelse = $_POST['beskrivelse'] ?? null;

    try {
        if ($action == "add") {
            $sql = "INSERT INTO Medlemmer (medlemskapstype, navn, epost, telefon, passord, fodselstall, pris, beskrivelse) 
                    VALUES (:medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :pris, :beskrivelse)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord,
                ':fodselstall' => $fodselstall,
                ':pris' => $pris,
                ':beskrivelse' => $beskrivelse
            ]);
        } elseif ($action == "update" && $medlem_id) {
            $sql = "UPDATE Medlemmer 
                    SET medlemskapstype = :medlemskapstype, navn = :navn, epost = :epost, telefon = :telefon, passord = :passord,
                        fodselstall = :fodselstall, pris = :pris, beskrivelse = :beskrivelse 
                    WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord,
                ':fodselstall' => $fodselstall,           
                ':pris' => $pris,
                ':beskrivelse' => $beskrivelse,
                ':medlem_id' => $medlem_id
            ]);
        } elseif ($action == "delete" && $medlem_id) {
            $sql = "DELETE FROM Medlemmer WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_members.php");
    exit();
}
?>
