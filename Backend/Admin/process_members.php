<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $medlem_id = $_POST['medlem_id'] ?? null;
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;

    try {
        if ($action == "add") {
            // Legg til medlem i databasen
            $sql = "INSERT INTO Medlemmer (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall) 
                    VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null, // Tillat NULL-verdier om ingen gruppe er valgt
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord, // Ingen hashing
                ':fodselstall' => $fodselstall
            ]);

        } elseif ($action == "update" && $medlem_id) {
            // Oppdater medlem i databasen
            $sql = "UPDATE Medlemmer 
                    SET gruppe_id = :gruppe_id, medlemskapstype = :medlemskapstype, navn = :navn, epost = :epost, telefon = :telefon, passord = :passord,
                        fodselstall = :fodselstall 
                    WHERE medlem_id = :medlem_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => $passord, // Ingen hashing
                ':fodselstall' => $fodselstall,
                ':medlem_id' => $medlem_id
            ]);

        } elseif ($action == "delete" && $medlem_id) {
            // Slett medlem fra databasen
            $sql = "DELETE FROM Medlemmer WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_members.php");
    exit();
}
?>
