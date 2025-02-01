<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /Backend/bruker_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Admin Startside</title>
</head>
<body>
    <h2>Velkommen, <?php echo htmlspecialchars($_SESSION['brukernavn']); ?>!</h2>
    <p><a href="logout.php">Logg ut</a></p>
</body>
</html>
