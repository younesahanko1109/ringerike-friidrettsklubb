<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Trenere i Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Trenere i Treningsgrupper</h2>
    <table border="1">
        <tr>
            <th>Trener ID</th>
            <th>Trener Navn</th>
            <th>Gruppe ID</th>
            <th>Kull (Gruppenavn)</th>
            <th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT Trener_Gruppe.trener_id, Trenere.navn AS trener_navn, 
                       Trener_Gruppe.gruppe_id, Treningsgrupper.kull AS gruppe_kull
                FROM Trener_Gruppe
                JOIN Trenere ON Trener_Gruppe.trener_id = Trenere.trener_id
                JOIN Treningsgrupper ON Trener_Gruppe.gruppe_id = Treningsgrupper.gruppe_id
                ORDER BY Trener_Gruppe.trener_id ASC";

        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_trener_gruppe.php' method='POST'>
                        <td>{$row['trener_id']}</td>
                        <td>{$row['trener_navn']}</td>
                        <td>{$row['gruppe_id']}</td>
                        <td>{$row['gruppe_kull']}</td>
                        <td>
                            <input type='hidden' name='trener_id' value='{$row['trener_id']}'>
                            <input type='hidden' name='gruppe_id' value='{$row['gruppe_id']}'>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil fjerne treneren fra gruppen?\")'>Fjern</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_trener_gruppe.php">
        <button>Legg til trener i treningsgruppe</button>
    </a>
    
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
