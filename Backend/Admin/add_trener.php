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
        <input type="text" name="telefon" required>

        <label for="spesialitet">Spesialitet:</label>
        <input type="text" name="spesialitet">

        <label for="erfaring">Erfaring:</label>
        <textarea name="erfaring"></textarea>

        <label for="erfaring">Erfaring:</label>
        <textarea name="erfaring"></textarea>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <button type="submit" name="action" value="add">Legg til trener</button>
    </form>

    <br>
    <a href="manage_trenere.php">
        <button>Administrer Trenere</button>
    </a>
</body>
</html>
