<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Friidrettsresultat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt bootcamp resultat</h2>
    <form action="process_bootcamp_result.php" method="POST">
        <label for="bruker_id">Bruker ID:</label>
        <input type="number" name="bruker_id" required>

        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>
        
        <label for="dato">Dato:</label>
        <input type="date" name="dato" required>

        <label for="sted">Sted:</label>
        <input type="text" name="sted" required>

        <label for="intensitet">Intensitet:</label>
        <input type="text" name="intensitet">

        <label for="ovelse">Øvelse:</label>
        <input type="text" name="ovelse">

        <label for="prestasjon">Prestasjon:</label>
        <input type="text" name="prestasjon">

        <button type="submit">Legg til resultat</button>
    </form>
</body>
</html>
