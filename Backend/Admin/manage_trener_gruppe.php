<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Trenere i Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Trenere i Treningsgrupper</h2>

    <?php
    // Vis feilmelding hvis den er satt i session
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']); // Fjern meldingen etter at den er vist
    }
    ?>
	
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

                        <td>
                            <select name='ny_gruppe_id' required>
                                <option value=''>Velg ny gruppe</option>";

                                // Hent alle treningsgrupper
                                $gruppe_sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
                                $gruppe_stmt = $pdo->query($gruppe_sql);
                                while ($gruppe = $gruppe_stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = ($row['gruppe_id'] == $gruppe['gruppe_id']) ? "selected" : "";
                                    echo "<option value='{$gruppe['gruppe_id']}' $selected>{$gruppe['gruppe_id']} - {$gruppe['kull']}</option>";
                                }

            echo "          </select>
                        </td>

                        <td>{$row['gruppe_kull']}</td>

                        <td>
                            <input type='hidden' name='trener_id' value='{$row['trener_id']}'>
                            <input type='hidden' name='gruppe_id' value='{$row['gruppe_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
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
