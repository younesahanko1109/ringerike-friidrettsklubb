<?php
session_start();
require __DIR__ . '/../supabase_connect.php';
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Medlem-Arrangement</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Medlem-Arrangement</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }

    // Hent alle medlemmer og lag array
    $medlemmer = [];
    $stmt = $pdo->query("SELECT medlem_id, navn FROM medlemmer ORDER BY medlem_id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $medlemmer[$row['medlem_id']] = $row['navn'];
    }

    // Hent alle arrangementer og lag array
    $arrangementer = [];
    $stmt = $pdo->query("SELECT arrangement_id, type FROM arrangement ORDER BY arrangement_id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arrangementer[$row['arrangement_id']] = $row['type'];
    }

    $stmt = $pdo->query("SELECT * FROM medlem_arrangement ORDER BY id ASC");
    ?>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Medlem ID</th>
            <th>Arrangement ID</th>
            <th>Handling</th>
        </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <form action="process_member_arrangement.php" method="POST">
                    <td><?= $row['id'] ?></td>
                    <td>
                        <select name="medlem_id">
                            <option value="">-- Velg Medlem --</option>
                            <?php foreach ($medlemmer as $id => $navn): ?>
                                <option value="<?= $id ?>" <?= $row['medlem_id'] == $id ? 'selected' : '' ?>>
                                    <?= $id ?> - <?= htmlspecialchars($navn) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="arrangement_id">
                            <option value="">-- Velg Arrangement --</option>
                            <?php foreach ($arrangementer as $id => $type): ?>
                                <option value="<?= $id ?>" <?= $row['arrangement_id'] == $id ? 'selected' : '' ?>>
                                    <?= $id ?> - <?= htmlspecialchars($type) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="action" value="update">Oppdater</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Slette denne koblingen?')">Slett</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="add_member_arrangement.php">
        <button>Legg til ny kobling</button>
    </a>
    <br><br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
