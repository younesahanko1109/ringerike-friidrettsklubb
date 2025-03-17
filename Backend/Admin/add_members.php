<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Legg til nytt medlem</h2> 
    <form action="process_members.php" method="POST">

        <label for="medlemskapstype">Medlemskapstype:</label>
        <select name="medlemskapstype" required>
            <option value="">Velg medlemskapstype</option>
            <option value="Friidrett">Friidrett</option>
            <option value="Bootcamp">Bootcamp</option>
            <option value="Kombinasjon">Kombinasjon</option>
        </select>

        <label for="navn">Navn:</label>
        <input type="text" name="navn" required>
        
        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>
        
        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" required>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <label for="fodselstall">Fødselsår:</label>
        <input type="number" name="fodselstall" required>

        <label for="gruppe_id">Treningsgruppe:</label>
        <select name="gruppe_id">
            <option value="">Velg treningsgruppe</option>
            <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT gruppe_id, navn FROM Treningsgrupper ORDER BY gruppe_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['gruppe_id']}'>
                          {$row['gruppe_id']} - {$row['navn']}
                      </option>";
            }
            ?>
        </select>

        <button type="submit" name="action" value="add">Legg til medlem</button>
    </form>
    
    <br>
    <a href="manage_members.php">
        <button>Administrer Medlemmer</button>
    </a>
</body>
</html>
