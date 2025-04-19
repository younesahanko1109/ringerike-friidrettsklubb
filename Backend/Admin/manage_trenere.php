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
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }

    require __DIR__ . '/../supabase_connect.php';

    $sql = "SELECT * FROM Trenere ORDER BY trener_id ASC";
    $stmt = $pdo->query($sql);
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
            <th>Bilde</th>
            <th>Handling</th>
        </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <form action="process_trener.php" method="POST" enctype="multipart/form-data">
                    <td><?= $row['trener_id'] ?></td>
                    <td><input type="text" name="navn" value="<?= htmlspecialchars($row['navn']) ?>" required></td>
                    <td><input type="email" name="epost" value="<?= htmlspecialchars($row['epost']) ?>" required></td>
                    <td><input type="tel" name="telefon" value="<?= htmlspecialchars($row['telefon']) ?>" required></td>
                    <td><input type="text" name="spesialitet" value="<?= htmlspecialchars($row['spesialitet']) ?>"></td>
                    <td><input type="text" name="erfaring" value="<?= htmlspecialchars($row['erfaring']) ?>"></td>
                    <td><input type="password" name="passord" value="<?= htmlspecialchars($row['passord']) ?>" required></td>
                    <td>
                        <?php if (!empty($row['bildet_trener'])): ?>
                            <img src="<?= htmlspecialchars($row['bildet_trener']) ?>" width="100"><br>
                            <button type="submit" name="action" value="delete_image" onclick="return confirm('Slette bildet?')">Slett bilde</button><br>
                        <?php else: ?>
                            Ingen bilde<br>
                        <?php endif; ?>
                        <input type="file" name="bilde">
                    </td>
                    <td>
                        <input type="hidden" name="trener_id" value="<?= $row['trener_id'] ?>">
                        <button type="submit" name="action" value="update">Oppdater</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Er du sikker på at du vil slette denne treneren?')">Slett</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="add_trener.php"><button>Tilbake til Legg til Trener</button></a>
    <br>
    <a href="start_side.php"><button>Tilbake til forsiden</button></a>
</body>
</html>
