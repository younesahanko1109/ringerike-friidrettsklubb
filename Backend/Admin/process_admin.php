<?php
session_start(); // Starter økten for å håndtere feilmeldinger
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $admin_id = $_POST['admin_id'] ?? null;
    $brukernavn = $_POST['brukernavn'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $rolle = $_POST['rolle'] ?? null;

    try {
        if ($action == "add") {
            // Lagre admin i lokal database
            $sql = "INSERT INTO administratorer (brukernavn, passord, epost, rolle)
                    VALUES (:brukernavn, :passord, :epost, :rolle)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':brukernavn' => $brukernavn,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':epost' => $epost,
                ':rolle' => $rolle
            ]);

        } elseif ($action == "update" && $admin_id) {
            // Oppdater admin-data
            $sql = "UPDATE administratorer 
                    SET brukernavn = :brukernavn, 
                        epost = :epost, 
                        rolle = :rolle
                    WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':brukernavn' => $brukernavn,
                ':epost' => $epost,
                ':rolle' => $rolle,
                ':admin_id' => $admin_id
            ]);

        } elseif ($action == "delete" && $admin_id) {
            // Slett fra lokal database
            $sql = "DELETE FROM administratorer WHERE admin_id = :admin_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id]);
        }

    } catch (Exception $e) {
        error_log("Feil i process_admin.php: " . $e->getMessage());
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_admin.php");
        exit();
    }

    // Alt gikk fint – redirect tilbake
    header("Location: manage_admin.php");
    exit();
}
?>
