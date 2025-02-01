<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Treningsøkt</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny treningsøkt</h2>

    <form action="process_training_session.php" method="POST">
        <input type="hidden" name="action" value="add">
		
        <label for="medlem_id">Medlem ID:</label>
        <select name="medlem_id" id="medlem_id" required>
            <option value="">Velg medlemID</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT medlem_id, navn FROM Medlemmer";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['medlem_id']}' 
                            data-navn='{$row['navn']}'>
                            {$row['medlem_id']} - {$row['navn']}
                    </option>";
            }
            ?>
        </select>

        <label for="navn">Navn:</label>
        <input type="text" id="navn" name="navn" required readonly>

        <label for="trener_id">Trener ID:</label>
        <select name="trener_id" id="trener_id" required>
            <option value="">Velg trenerID</option>
            <?php
            $sql = "SELECT trener_id, navn FROM Trenere";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['trener_id']}' 
                            data-navn='{$row['navn']}'>
                            {$row['trener_id']} - {$row['navn']}
                    </option>";
            }
            ?>
        </select>

        <label for="treningsgruppe">Treningsgruppe:</label>
        <input type="text" name="treningsgruppe" required>

        <label for="ukedager">Ukedager:</label>
        <input type="text" name="ukedager" required>

        <label for="start_tid">Starttid:</label>
        <input type="time" name="start_tid" required>

        <label for="slutt_tid">Slutttid:</label>
        <input type="time" name="slutt_tid" required>

        <label for="sted">Sted:</label>
        <input type="text" name="sted" required>

        <button type="submit">Legg til treningsøkt</button>
    </form>

    <br>
    <a href="manage_training_sessions.php">
        <button>Administrer Treningsøkter</button>
    </a>

    <script>
        // Automatisk fylling av navn når medlem_id velges
        document.getElementById('medlem_id').addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var navn = selectedOption.getAttribute('data-navn');
            document.getElementById('navn').value = navn ? navn : '';
        });
    </script>

</body>
</html>
