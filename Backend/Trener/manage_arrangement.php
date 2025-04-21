<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Arrangementer</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Arrangementer</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }

    require __DIR__ . '/../supabase_connect.php';

    $sql = "SELECT * FROM arrangement ORDER BY arrangement_id ASC";
    $stmt = $pdo->query($sql);
    ?>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Trener ID</th>
            <th>Navn</th>
            <th>Dato</th>
            <th>Tid</th>
            <th>Sted</th>
            <th>Type</th>
            <th>Beskrivelse</th>
            <th>Registreringsdato</th>
            <th>Handling</th>
        </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <form action="../Admin/process_arrangement.php" method="POST">
                    <td><?= $row['arrangement_id'] ?></td>
                    <td><input type="number" name="trener_id" value="<?= $row['trener_id'] ?>" required></td>
                    <td><input type="text" name="navn" value="<?= htmlspecialchars($row['navn']) ?>" required></td>
                    <td><input type="date" name="dato" value="<?= $row['dato'] ?>" required></td>
                    <td><input type="time" name="tid" value="<?= $row['tid'] ?>"></td>
                    <td><input type="text" name="sted" value="<?= htmlspecialchars($row['sted']) ?>" required></td>
                    <td><input type="text" name="type" value="<?= htmlspecialchars($row['type']) ?>"></td>
                    <td><input type="text" name="beskrivelse" value="<?= htmlspecialchars($row['beskrivelse']) ?>"></td>
                    <td><?= $row['registreringsdato'] ?></td>
                    <td>
                        <input type="hidden" name="arrangement_id" value="<?= $row['arrangement_id'] ?>">
                        <button type="submit" name="action" value="update">Oppdater</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Er du sikker på at du vil slette dette arrangementet?')">Slett</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="add_arrangement.php"><button>Legg til nytt arrangement</button></a>
    <br><br>
    <a href="trener_info.php"><button>Tilbake til forsiden</button></a>
</body>
</html>
