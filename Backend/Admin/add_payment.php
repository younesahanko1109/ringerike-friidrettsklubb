<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Betaling</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny betaling</h2>

    <form action="process_payment.php" method="POST">
        <input type="hidden" name="action" value="add">

        <label for="medlem_id">Medlem ID:</label>
        <select name="medlem_id" id="medlem_id" required>
            <option value="">Velg medlem ID</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT medlem_id, navn, medlemskapstype FROM Medlemmer";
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

        <label for="type">Medlemskapstype:</label>
        <input type="text" name="type" id="type" readonly required>

        <label for="belop">Beløp:</label>
        <input type="number" step="0.01" name="belop" required>

        <label for="dato">Dato:</label>
        <input type="date" name="dato" required>

        <label for="status">Status:</label>
        <select name="status">
            <option value="ventende">Ventende</option>
            <option value="fullført">Fullført</option>
            <option value="avbrutt">Avbrutt</option>
        </select>

        <label for="referansenummer">Referansenummer:</label>
        <input type="text" name="referansenummer">

        <button type="submit">Legg til betaling</button>
    </form>

    <br>
    <a href="manage_payments.php">
        <button>Administrer betalinger</button>
    </a>

    <script>
        document.getElementById('medlem_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const medlemskap = selected.getAttribute('data-medlemskap');
            document.getElementById('type').value = medlemskap || '';
        });
    </script>
</body>
</html>
