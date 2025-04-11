<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Treningsgruppe</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny treningsgruppe</h2>

    <form action="process_treningsgruppe.php" method="POST">
        <input type="hidden" name="action" value="add">

        <label for="kull">Kull (Gruppenavn):</label>
        <input type="text" name="kull" id="kull" required>

        <label for="treningsdager">Treningsdager og tider:</label>
        <input type="text" name="treningsdager" id="treningsdager" required>

        <label for="beskrivelse">Beskrivelse:</label>
        <textarea name="beskrivelse" id="beskrivelse"></textarea>

        <label for="trenere">Velg trener(e):</label>
        <div id="trenere" style="margin-bottom: 1em;">
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT trener_id, navn FROM Trenere ORDER BY navn ASC";
            $stmt = $pdo->query($sql);
            while ($trener = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<div>
                        <label>
                            <input type='checkbox' name='trenere[]' value='{$trener['trener_id']}'>
                            {$trener['navn']}
                        </label>
                      </div>";
            }
            ?>
        </div>

        <button type="submit">Legg til treningsgruppe</button>
    </form>

    <br>
    <a href="manage_treningsgrupper.php">
        <button>Administrer treningsgrupper</button>
    </a>
</body>
</html>
