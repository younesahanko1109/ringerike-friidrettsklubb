<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Treningsøkter</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Treningsøkter</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Bruker ID</th>
			<th>Trener ID</th>
            <th>Treningsgruppe</th>
            <th>Ukedager</th>
            <th>Starttid</th>
            <th>Slutttid</th>
            <th>Sted</th>

        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Treningsokter ORDER BY okt_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_training_session.php' method='POST'>
                        <td>{$row['okt_id']}</td>
                        <td><input type='number' name='medlem_id' value='{$row['medlem_id']}' required></td>
						<td><input type='number' name='trener_id' value='{$row['trener_id']}'></td>
                        <td><input type='text' name='treningsgruppe' value='{$row['treningsgruppe']}' required></td>
                        <td><input type='text' name='ukedager' value='{$row['ukedager']}' required></td>
                        <td><input type='time' name='start_tid' value='{$row['start_tid']}' required></td>
                        <td><input type='time' name='slutt_tid' value='{$row['slutt_tid']}' required></td>
                        <td><input type='text' name='sted' value='{$row['sted']}' required></td>                       
                        <td>
                            <input type='hidden' name='okt_id' value='{$row['okt_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne økten?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_training_session.php">
        <button>Tilbake til Legg til Treningsøkt</button>
    </a>
	
	<br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
