<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Administrator</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til ny administrator</h2>

    <form action="process_admin.php" method="POST">
        <input type="hidden" name="action" value="add">

        <label for="brukernavn">Brukernavn:</label>
        <input type="text" name="brukernavn" required>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>

        <label for="rolle">Rolle:</label>
        <input type="text" name="rolle" value="standard" required>

        <button type="submit">Legg til administrator</button>
    </form>

    <br>
    <a href="manage_admin.php">
        <button>Administrer administratorer</button>
    </a>
</body>
</html>
