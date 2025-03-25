<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brukernavn = $_POST['brukernavn'] ?? '';
    $passord = $_POST['passord'] ?? '';

    // ADMIN
    $sql_admin = "SELECT * FROM administratorer WHERE brukernavn = :brukernavn";
    $stmt_admin = $pdo->prepare($sql_admin);
    $stmt_admin->execute([':brukernavn' => $brukernavn]);
    $admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($passord, $admin['passord'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['brukernavn'] = $admin['brukernavn'];
        header("Location: Admin/start_side.php");
        exit();
    }

    // MEDLEM
    $sql_member = "SELECT * FROM Medlemmer WHERE epost = :brukernavn";
    $stmt_member = $pdo->prepare($sql_member);
    $stmt_member->execute([':brukernavn' => $brukernavn]);
    $member = $stmt_member->fetch(PDO::FETCH_ASSOC);

    if ($member && password_verify($passord, $member['passord'])) {
        $_SESSION['medlem_id'] = $member['medlem_id'];
        $_SESSION['brukernavn'] = $member['epost'];
        header("Location: Medlem/member_info.php");
        exit();
    }

    // TRENER
    $sql_trener = "SELECT * FROM Trenere WHERE epost = :brukernavn";
    $stmt_trener = $pdo->prepare($sql_trener);
    $stmt_trener->execute([':brukernavn' => $brukernavn]);
    $trener = $stmt_trener->fetch(PDO::FETCH_ASSOC);

    if ($trener && !empty($trener['passord']) && password_verify($passord, $trener['passord'])) {
        $_SESSION['trener_id'] = $trener['trener_id'];
        $_SESSION['brukernavn'] = $trener['epost'];

        // Sjekk om filen faktisk finnes
        if (file_exists(__DIR__ . "/Admin/trener_info.php")) {
            header("Location: Admin/trener_info.php");
            exit();
        } else {
            echo "Filen Admin/trener_info.php finnes ikke.";
            exit();
        }
    }

    // Feilmelding hvis ingen passet
    echo "Feil brukernavn eller passord.";
}
?>
