<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Legg til nyhet</title>
</head>
<body>
    <h2>Nyhetsopprettelse</h2>
    <form action="../Backend_process/process_nyheter.php" method="POST" enctype="multipart/form-data">
        <label for="tittel">Tittel:</label><br>
        <input type="text" name="tittel" required><br><br>

        <label for="innhold">Innhold:</label><br>
        <textarea name="innhold" rows="6" cols="40" required></textarea><br><br>

        <label for="bilde">Bilde (valgfritt):</label><br>
        <input type="file" name="bilde"><br><br>

        <input type="submit" value="Publiser nyhet">
    </form>
</body>
</html>
