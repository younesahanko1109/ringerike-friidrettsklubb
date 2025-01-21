<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Trener</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny trener</h2>
    <form action="process_trener.php" method="POST">
        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>

        <label for="telefon">Telefon:</label>
        <input type="number" name="telefon" required>

        <label for="spesialitet">Spesialitet:</label>
        <input type="text" name="spesialitet" required>

        <label for="erfaring">Erfaring:</label>
        <textarea name="erfaring" rows="4"></textarea>

        <button type="submit">Legg til trener</button>
    </form>
</body>
</html>
