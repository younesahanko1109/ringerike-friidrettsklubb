<?php
require_once __DIR__ . '/access_control.php';
require_admin_access();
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
