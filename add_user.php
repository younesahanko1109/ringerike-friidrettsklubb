<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt medlem</h2> 
    <form action="process_member.php" method="POST">
        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>
        
        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>
        
        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" required>

        <label for="medlemskapstype">Medlemskapstype:</label>
        <input type="text" name="medlemskapstype" required>

        <label for="pris">Pris:</label>
        <input type="number" step="0.01" name="pris" required>

        <label for="beskrivelse">Beskrivelse:</label>
        <textarea name="beskrivelse" rows="4"></textarea>

        <button type="submit">Legg til medlem</button>
    </form>
</body>
</html>
