<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Friidrettsresultater</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Friidrettsresultater</h2>
	
	    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . (htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Medlem ID</th>
            <th>Medlemskapstype</th>
            <th>Navn</th>
            <th>Dato</th>
            <th>Sted</th>
            <th>Øvelse</th>
            <th>Distanse i M</th>
            <th>Startnummer</th>
            <th>Resultat</th>
            <th>Plassering</th>
            <th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Friidrettresultater ORDER BY resultat_f_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='../Admin/process_friidrett_result.php' method='POST'>
                        <td>{$row['resultat_f_id']}</td>
                        <td><input type='number' name='medlem_id' value='{$row['medlem_id']}' readonly></td>
                        <td><input type='text' name='medlemskapstype' value='{$row['medlemskapstype']}' readonly></td>
                        <td><input type='text' name='navn' value='{$row['navn']}' readonly></td>
                        <td><input type='date' name='dato' value='{$row['dato']}' required></td>
                        <td><input type='text' name='sted' value='{$row['sted']}' required></td>
                        <td><input type='text' name='ovelse' value='{$row['ovelse']}' required></td>
                        <td><input type='number' name='distanse' value='{$row['distanse']}'></td>
                        <td><input type='number' name='startnummer' value='{$row['startnummer']}'></td>
                        <td><input type='text' name='resultat' value='{$row['resultat']}'></td>
                        <td><input type='number' name='plassering' value='{$row['plassering']}'></td>
                        <td>
                            <input type='hidden' name='resultat_f_id' value='{$row['resultat_f_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette dette resultatet?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_friidrett_result.php">
        <button>Legg til nytt resultat</button>
    </a>

    <br>
    <a href="trener_info.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
