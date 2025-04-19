<?php
session_start();
require '../../supabase_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Hent alle nyheter
$response = $supabase->from('Nyheter')->select('*')->order('opprettet_dato', 'desc')->execute();

if ($response->error) {
    die("Feil ved henting av nyheter: " . $response->error->message);
}

$nyheter = $response->data;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrer Nyheter</title>
    <link rel="stylesheet" href="../../Frontend/style.css">
</head>
<body>
    <div class="container">
        <h2>Administrer Nyheter</h2>
        <a href="add_nyhet.php" class="btn btn-success">+ Legg til nyhet</a><br><br>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Tittel</th>
                    <th>Innhold</th>
                    <th>Bilde</th>
                    <th>Dato</th>
                    <th>Handlinger</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nyheter as $nyhet): ?>
                    <tr>
                        <td><?= htmlspecialchars($nyhet['tittel']) ?></td>
                        <td><?= substr(htmlspecialchars($nyhet['innhold']), 0, 100) . '...' ?></td>
                        <td>
                            <?php if ($nyhet['bilde_url']): ?>
                                <img src="../../<?= htmlspecialchars($nyhet['bilde_url']) ?>" width="100">
                            <?php else: ?>
                                Ingen
                            <?php endif; ?>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($nyhet['opprettet_dato'])) ?></td>
                        <td>
                            <a href="edit_nyhet.php?nyhet_id=<?= $nyhet['nyhet_id'] ?>" class="btn btn-primary">Endre</a>
                            <a href="delete_nyhet.php?nyhet_id=<?= $nyhet['nyhet_id'] ?>" class="btn btn-danger" onclick="return confirm('Er du sikker på at du vil slette denne nyheten?')">Slett</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
