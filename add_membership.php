<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Medlemskap</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt medlemskap</h2>
    <form action="process_membership.php" method="POST">
        <label for="type">Type:</label>
        <input type="text" name="type" required>
        
        <label for="pris">Pris:</label>
        <input type="number" step="0.01" name="pris" required>
        
        <label for="beskrivelse">Beskrivelse:</label>
        <textarea name="beskrivelse" required></textarea>

        <button type="submit">Legg til medlemskap</button>
    </form>
</body>
</html>
