<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Bootcampresultater</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Bootcampresultater</h2>
	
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
            <th>Intensitet</th>
            <th>Øvelse</th>
            <th>Prestasjon</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Bootcampresultater ORDER BY resultat_b_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_bootcamp_result.php' method='POST'>
                        <td>{$row['resultat_b_id']}</td>
                        <td><input type='number' name='medlem_id' value='{$row['medlem_id']}' readonly></td>
                        <td><input type='text' name='medlemskapstype' value='{$row['medlemskapstype']}' readonly></td>
                        <td><input type='text' name='navn' value='{$row['navn']}' readonly></td>
                        <td><input type='date' name='dato' value='{$row['dato']}' required></td>
                        <td><input type='text' name='sted' value='{$row['sted']}' required></td>
                        <td><input type='text' name='intensitet' value='{$row['intensitet']}'></td>
                        <td><input type='text' name='ovelse' value='{$row['ovelse']}'></td>
                        <td><input type='text' name='prestasjon' value='{$row['prestasjon']}'></td>
                        <td>
                            <input type='hidden' name='resultat_b_id' value='{$row['resultat_b_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>
	
	<br>
    <a href="add_bootcamp_result.php">
        <button>Legg til nytt resultat</button>
    </a>
	
	<br>
    <a href="trener_info.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
