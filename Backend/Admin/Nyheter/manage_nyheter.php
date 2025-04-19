<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Nyheter</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Nyheter</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }

    require __DIR__ . '/../../supabase_connect.php';

    $sql = "SELECT * FROM Nyheter ORDER BY opprettet_dato DESC";
    $stmt = $pdo->query($sql);
    ?>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tittel</th>
            <th>Innhold</th>
            <th>Bilde</th>
            <th>Opprettet dato</th>
            <th>Handling</th>
        </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <form action="process_nyheter.php" method="POST" enctype="multipart/form-data">
                    <td><?= $row['nyhet_id'] ?></td>
                    <td><input type="text" name="tittel" value="<?= htmlspecialchars($row['tittel']) ?>" required></td>
                    <td><textarea name="innhold" rows="3" required><?= htmlspecialchars($row['innhold']) ?></textarea></td>
                    <td>
                        <?php if (!empty($row['bilde_url'])): ?>
                            <img src="<?= htmlspecialchars($row['bilde_url']) ?>" width="100"><br>
                            <button type="submit" name="action" value="delete_image" onclick="return confirm('Slette bildet?')">Slett bilde</button><br>
                        <?php else: ?>
                            Ingen bilde<br>
                        <?php endif; ?>
                        <input type="file" name="bilde">
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($row['opprettet_dato'])) ?></td>
                    <td>
                        <input type="hidden" name="nyhet_id" value="<?= $row['nyhet_id'] ?>">
                        <button type="submit" name="action" value="update">Oppdater</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Slette denne nyheten?')">Slett</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="add_nyheter.php"><button>Legg til ny nyhet</button></a>
    <br><br>
    <a href="../start_side.php"><button>Tilbake til forsiden</button></a>
</body>
</html>
