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
        <label for="bruker_id">Bruker ID:</label>
        <input type="number" name="bruker_id" required>

        <label for="belop">Beløp:</label>
        <input type="number" step="0.01" name="belop" required>

        <label for="dato">Dato:</label>
        <input type="date" name="dato" required>

        <label for="type">Type:</label>
        <input type="text" name="type" required>

        <label for="status">Status:</label>
        <select name="status">
            <option value="betalt">Betalt</option>
            <option value="ventende">Ventende</option>
            <option value="avvist">Avvist</option>
        </select>

        <label for="referansenummer">Referansenummer:</label>
        <input type="text" name="referansenummer" required>

        <button type="submit">Legg til betaling</button>
    </form>
</body>
</html>
