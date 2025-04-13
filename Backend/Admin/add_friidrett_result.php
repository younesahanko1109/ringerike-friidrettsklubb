<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Friidrettsresultat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt friidrettsresultat</h2>

    <form action="process_friidrett_result.php" method="POST">
        <input type="hidden" name="action" value="add">

        <label for="medlem_id">Bruker ID:</label>
        <select name="medlem_id" id="medlem_id" required>
            <option value="">Velg medlem ID</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT medlem_id, navn, medlemskapstype 
                    FROM Medlemmer 
                    WHERE medlemskapstype IN ('Friidrett', 'Kombinasjon')";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['medlem_id']}' 
                            data-navn='{$row['navn']}' 
                            data-medlemskap='{$row['medlemskapstype']}'>
                            {$row['medlem_id']} - {$row['navn']} ({$row['medlemskapstype']})
                    </option>";
            }
            ?>
        </select>

        <label for="medlemskapstype">Medlemskapstype:</label>
        <input type="text" id="medlemskapstype" name="medlemskapstype" required readonly>

        <label for="navn">Navn:</label>
        <input type="text" id="navn" name="navn" required readonly>

        <label for="dato">Dato:</label>
        <input type="date" name="dato" required>

        <label for="sted">Sted:</label>
        <input type="text" name="sted" required>

        <label for="ovelse">Øvelse:</label>
        <input type="text" name="ovelse" required>

        <label for="distanse">Distanse i M:</label>
        <input type="number" name="distanse">

        <label for="startnummer">Startnummer:</label>
        <input type="number" name="startnummer">

        <label for="resultat">Resultat:</label>
        <input type="text" name="resultat">

        <label for="plassering">Plassering:</label>
        <input type="number" name="plassering">

        <button type="submit">Legg til resultat</button>
    </form>

    <br>
    <a href="manage_friidrett_result.php">
        <button>Administrer resultater</button>
    </a>

    <script>
        document.getElementById('medlem_id').addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var navn = selectedOption.getAttribute('data-navn');
            var medlemskap = selectedOption.getAttribute('data-medlemskap');
            document.getElementById('navn').value = navn ? navn : '';
            document.getElementById('medlemskapstype').value = medlemskap ? medlemskap : '';
        });
    </script>

</body>
</html>
