<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /Backend/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Velkommen til Admin-panelet</h1>
    <ul>
        <li><a href="add_treningsgruppe.php">Legg til Treningsgruppe</a></li>
		<li><a href="add_members.php">Legg til Medlem</a></li>
		<li><a href="add_trener.php">Legg til Trener</a></li>
		<li><a href="add_trener_gruppe.php">Legg til Treningsøkt</a></li>
        <li><a href="add_friidrett_result.php">Legg til Friidrett Resultat</a></li>
        <li><a href="add_bootcamp_result.php">Legg til Bootcamp Resultat</a></li>
        <li><a href="add_payment.php">Legg til Betaling</a></li>
		<li><a href="add_admin.php">Legg til Admin</a></li>
		
		
    </ul>
</body>
</html>
