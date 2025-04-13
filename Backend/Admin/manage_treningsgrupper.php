<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Treningsgrupper</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Kull (Gruppenavn)</th>
            <th>Treningsdager</th>
            <th>Beskrivelse</th>
            <th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Treningsgrupper ORDER BY gruppe_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_treningsgruppe.php' method='POST'>
                        <td>{$row['gruppe_id']}</td>
                        <td><input type='text' name='kull' value='{$row['kull']}' required></td>
                        <td><input type='text' name='treningsdager' value='{$row['treningsdager']}' required></td>
                        <td><input type='text' name='beskrivelse' value='{$row['beskrivelse']}'></td>
                        <td>
                            <input type='hidden' name='gruppe_id' value='{$row['gruppe_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne treningsgruppen?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_treningsgruppe.php">
        <button>Legg til ny treningsgruppe</button>
    </a>
    
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>    

</body><!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Treningsgrupper</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Kull (Gruppenavn)</th>
            <th>Treningsdager</th>
            <th>Beskrivelse</th>
            <th>Trenere</th>
            <th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Treningsgrupper ORDER BY gruppe_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Hent alle trenere
            $alle_trenere_stmt = $pdo->query("SELECT trener_id, navn FROM Trenere");
            $alle_trenere = $alle_trenere_stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hent trenere knyttet til denne gruppen
            $gruppe_trenere_stmt = $pdo->prepare("SELECT trener_id FROM Trener_Gruppe WHERE gruppe_id = ?");
            $gruppe_trenere_stmt->execute([$row['gruppe_id']]);
            $valgte_trenere = array_column($gruppe_trenere_stmt->fetchAll(PDO::FETCH_ASSOC), 'trener_id');

            echo "<tr>
                    <form action='process_treningsgruppe.php' method='POST'>
                        <td>{$row['gruppe_id']}</td>
                        <td><input type='text' name='kull' value='{$row['kull']}' required></td>
                        <td><input type='text' name='treningsdager' value='{$row['treningsdager']}' required></td>
                        <td><input type='text' name='beskrivelse' value='{$row['beskrivelse']}'></td>
                        <td>
                            <select name='trenere[]' multiple size='3'>";
                            foreach ($alle_trenere as $trener) {
                                $selected = in_array($trener['trener_id'], $valgte_trenere) ? "selected" : "";
                                echo "<option value='{$trener['trener_id']}' $selected>{$trener['navn']}</option>";
                            }
            echo "      </select>
                        </td>
                        <td>
                            <input type='hidden' name='gruppe_id' value='{$row['gruppe_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne treningsgruppen?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_treningsgruppe.php">
        <button>Legg til ny treningsgruppe</button>
    </a>
    
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>    
</body>
</html>
