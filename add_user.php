<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Bruker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny bruker</h2>
    <form action="process_user.php" method="POST">
        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>
        
        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>
        
        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" required>

        <label for="medlemskapstype">Medlemskapstype:</label>
        <input type="text" name="medlemskapstype" required>

        <button type="submit">Legg til bruker</button>
    </form>
</body>
</html>
