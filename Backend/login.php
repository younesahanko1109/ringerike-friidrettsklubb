<?php
session_start();
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brukernavn = $_POST['brukernavn'] ?? '';
    $passord = $_POST['passord'] ?? '';

    // Sjekk om brukeren er administrator
    $sql_admin = "SELECT * FROM administratorer WHERE brukernavn = :brukernavn";
    $stmt_admin = $pdo->prepare($sql_admin);
    $stmt_admin->execute([':brukernavn' => $brukernavn]);
    $admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

    if ($admin && $passord === $admin['passord']) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['brukernavn'] = $admin['brukernavn'];
        header("Location: Admin/start_side.php");
        exit();
    }

    // Sjekk om brukeren er et medlem
    $sql_member = "SELECT * FROM Medlemmer WHERE epost = :brukernavn";
    $stmt_member = $pdo->prepare($sql_member);
    $stmt_member->execute([':brukernavn' => $brukernavn]);
    $member = $stmt_member->fetch(PDO::FETCH_ASSOC);

    if ($member && $passord === $member['passord']) {
        $_SESSION['medlem_id'] = $member['medlem_id'];
        $_SESSION['brukernavn'] = $member['epost'];
        header("Location: Medlem/member_info.php");
        exit();
    }

    echo "Feil brukernavn eller passord.";
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Logg inn</title>
</head>
<body>
    <h2>Logg inn</h2>
    <form action="login.php" method="POST">
        <label for="brukernavn">E-post / Brukernavn:</label>
        <input type="text" name="brukernavn" required>
        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>
        <button type="submit">Logg inn</button>
    </form>
    <h3>Glemt passord?</h3>
    <form action="request_password_reset.php" method="POST">
        <label for="email">E-postadresse:</label>
        <input type="email" name="email" required>
        <button type="submit">Send tilbakestillingslenke</button>
    </form>
</body>
</html>
