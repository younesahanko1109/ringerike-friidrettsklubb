<?php
session_start();
require 'supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brukernavn = $_POST['brukernavn'] ?? '';
    $passord = $_POST['passord'] ?? '';

    $sql = "SELECT * FROM administratorer WHERE brukernavn = :brukernavn";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':brukernavn' => $brukernavn]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $passord === $admin['passord']) { 
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['brukernavn'] = $admin['brukernavn'];
		$baseUrl = "/BOP3000/ringerike-friidrettsklubb/Backend/Admin/";
        header("Location: Admin/start_side.php");
        exit();
    } else {
        echo "Feil brukernavn eller passord.";
    }
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Logg inn</title>
</head>
<body>
    <h2>Administratorinnlogging</h2>
    <form action="login.php" method="POST">
        <label for="brukernavn">Brukernavn:</label>
        <input type="text" name="brukernavn" required>
        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>
        <button type="submit">Logg inn</button>
    </form>
</body>
</html>
