<?php
require_once __DIR__ . '/access_control.php';
require_admin_access();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Trener i Treningsgruppe</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til trener i treningsgruppe</h2> 

    <form action="process_trener_gruppe.php" method="POST">
    <?= admin_csrf_field() ?>
        <label for="trener_id">Velg trener:</label>
        <select name="trener_id" required>
            <option value="">Velg trener</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT trener_id, navn FROM Trenere ORDER BY trener_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['trener_id']}'>{$row['trener_id']} - {$row['navn']}</option>";
            }
            ?>
        </select>

        <label for="gruppe_id">Velg treningsgruppe:</label>
        <select name="gruppe_id" required>
            <option value="">Velg gruppe</option>
            <?php
            $sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['gruppe_id']}'> {$row['gruppe_id']} - {$row['kull']} </option>";
            }
            ?>
        </select>

        <button type="submit" name="action" value="add">Legg til trener i gruppe</button>
    </form>

    <br>
    <a href="manage_trener_gruppe.php">
        <button>Administrer Trener-Gruppe</button>
    </a>
</body>
</html>
