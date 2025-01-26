<?php
ob_start(); // Start output buffering
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $admin_id = $_POST['admin_id'] ?? null;
    $brukernavn = $_POST['brukernavn'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $rolle = $_POST['rolle'] ?? null;

    try {
        if ($action == "add") {
            // Legg til ny admin
            $sql = "INSERT INTO administratorer (brukernavn, passord, epost, rolle)
                    VALUES (:brukernavn, :passord, :epost, :rolle)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':brukernavn' => $brukernavn,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT), // Hash passordet
                ':epost' => $epost,
                ':rolle' => $rolle
            ]);
            echo "Administrator lagt til!";
        } elseif ($action == "update" && $admin_id) {
            // Oppdater admin
            $sql = "UPDATE administratorer 
                    SET brukernavn = :brukernavn, 
                        passord = :passord, 
                        epost = :epost, 
                        rolle = :rolle
                    WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':brukernavn' => $brukernavn,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT), // Hash passordet
                ':epost' => $epost,
                ':rolle' => $rolle,
                ':admin_id' => $admin_id
            ]);
            echo "Administrator oppdatert!";
        } elseif ($action == "delete" && $admin_id) {
            // Slett admin
            $sql = "DELETE FROM administratorer WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id]);
            echo "Administrator slettet!";
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        echo "En feil oppstod: " . $e->getMessage();
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_admin.php");
    exit();
}
?>
