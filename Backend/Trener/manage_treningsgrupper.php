<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Treningsgrupper</h2>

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
            echo "<tr>
                <form action='../Admin/process_treningsgruppe.php' method='POST'>
                    <td>{$row['gruppe_id']}</td>
                    <td><input type='text' name='kull' value='{$row['kull']}' required></td>
                    <td><input type='text' name='treningsdager' value='{$row['treningsdager']}' required></td>
                    <td><input type='text' name='beskrivelse' value='{$row['beskrivelse']}'></td>
                    <td>";

            // 💡 Hent alle trenere
            $alle_trenere = $pdo->query("SELECT trener_id, navn FROM Trenere")->fetchAll(PDO::FETCH_ASSOC);

            // 💡 Hent trenere som er knyttet til gruppen
            $gruppe_trenere = $pdo->prepare("SELECT trener_id FROM Trener_Gruppe WHERE gruppe_id = ?");
            $gruppe_trenere->execute([$row['gruppe_id']]);
            $valgte_trenere = array_column($gruppe_trenere->fetchAll(PDO::FETCH_ASSOC), 'trener_id');

            // ✅ Multiselect for trenere
            echo "<select name='trenere[]' multiple size='3'>";
            foreach ($alle_trenere as $trener) {
                $selected = in_array($trener['trener_id'], $valgte_trenere) ? "selected" : "";
                echo "<option value='{$trener['trener_id']}' $selected>{$trener['navn']}</option>";
            }
            echo "</select>";

            echo "</td>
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
    <a href="trener_info.php">
        <button>Tilbake til forsiden</button>
    </a>    
</body>
</html>
