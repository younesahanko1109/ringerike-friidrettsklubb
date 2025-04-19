<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Trenere</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Trenere</h2>

    <?php
    // Vis feilmelding hvis den er satt i session
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']); // Fjern meldingen etter at den er vist
    }
    ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Navn</th>
            <th>E-post</th>
            <th>Telefon</th>
            <th>Spesialitet</th>
            <th>Erfaring</th>
            <th>Passord</th>
			<th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';


        $sql = "SELECT * FROM Trenere ORDER BY trener_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_trener.php' method='POST'>
                        <td>{$row['trener_id']}</td>
                    <td><input type='text' name='navn' value='{$row['navn']}'
                               pattern='^[A-Za-zÆØÅæøå\s\-]+$'
                               title='Navn kan ikke inneholde tall eller spesialtegn' required></td>
                    <td><input type='email' name='epost' value='{$row['epost']}' required></td>
                    <td><input type='tel' name='telefon' value='{$row['telefon']}'
                               pattern='[49][0-9]{7}'
                               title='8 sifre som starter med 4 eller 9' required></td>
                        <td><input type='text' name='spesialitet' value='{$row['spesialitet']}'></td>
                        <td><input type='text' name='erfaring' value='{$row['erfaring']}'></td>
						<td><input type='password' name='passord' value='{$row['passord']}' required></td>
                        <td>
                            <input type='hidden' name='trener_id' value='{$row['trener_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne treneren?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_trener.php">
        <button>Tilbake til Legg til Trener</button>
    </a>
	
	<br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
