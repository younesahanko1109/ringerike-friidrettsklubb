<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Resultat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt resultat</h2>
    <form action="process_friidrett_result.php" method="POST">
        <label for="bruker_id">Bruker ID:</label>
        <input type="number" name="bruker_id" required>

        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>
        
        <label for="dato">Dato:</label>
        <input type="date" name="dato" required>

        <label for="sted">Sted:</label>
        <input type="text" name="sted" required>

        <label for="ovelse">Øvelse:</label>
        <input type="text" name="ovelse" required>

        <label for="distanse">Distanse:</label>
        <input type="number" name="distanse">

        <label for="startnummer">Startnummer:</label>
        <input type="number" name="startnummer">

        <label for="resultat">Resultat:</label>
        <input type="text" name="resultat">

        <label for="plassering">Plassering:</label>
        <input type="number" name="plassering">

        <button type="submit">Legg til resultat</button>
    </form>
</body>
</html>
