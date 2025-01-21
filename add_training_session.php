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
        <label for="bruker_id">Bruker ID:</label>
        <input type="number" name="bruker_id" required>

        <label for="trener_id">Trener ID:</label>
        <input type="number" name="trener_id" required>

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
</body>
</html>
