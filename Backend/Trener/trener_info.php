<?php
session_start();
require '../supabase_connect.php';

// Sjekk om trener er innlogget
if (!isset($_SESSION['trener_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}

$trener_id = $_SESSION['trener_id'];

// Hent trenerens navn
$sql_trener = "SELECT navn FROM Trenere WHERE trener_id = :trener_id";
$stmt_trener = $pdo->prepare($sql_trener);
$stmt_trener->execute([':trener_id' => $trener_id]);
$trener = $stmt_trener->fetch(PDO::FETCH_ASSOC);

// Hent trenerens treningsgrupper
$sql_grupper = "SELECT g.kull, g.treningsdager, g.beskrivelse
                FROM Trener_Gruppe tg
                JOIN Treningsgrupper g ON tg.gruppe_id = g.gruppe_id
                WHERE tg.trener_id = :trener_id";
$stmt_grupper = $pdo->prepare($sql_grupper);
$stmt_grupper->execute([':trener_id' => $trener_id]);
$grupper = $stmt_grupper->fetchAll(PDO::FETCH_ASSOC);

// Hent trenerens arrangementer
$sql_arrangement = "SELECT navn, dato, tid, sted, type, beskrivelse
                    FROM arrangement
                    WHERE trener_id = :trener_id
                    ORDER BY dato ASC";
$stmt_arrangement = $pdo->prepare($sql_arrangement);
$stmt_arrangement->execute([':trener_id' => $trener_id]);
$arrangementer = $stmt_arrangement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Trenerinfo</title>
</head>
<body>
    <h2>Velkommen, <?php echo htmlspecialchars($trener['navn']); ?>!</h2>

    <h3>Dine Treningsgrupper</h3>
    <?php if (count($grupper) > 0): ?>
        <ul>
            <?php foreach ($grupper as $gruppe): ?>
                <li>
                    <strong>Kull:</strong> <?php echo $gruppe['kull']; ?> |
                    <strong>Tid:</strong> <?php echo $gruppe['treningsdager']; ?> |
                    <strong>Beskrivelse:</strong> <?php echo $gruppe['beskrivelse']; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Du er ikke registrert i noen treningsgrupper.</p>
    <?php endif; ?>

    <h3>Dine Arrangementer</h3>
    <?php if (count($arrangementer) > 0): ?>
        <ul>
            <?php foreach ($arrangementer as $arr): ?>
                <li>
                    <strong>Navn:</strong> <?php echo htmlspecialchars($arr['navn']); ?> |
                    <strong>Dato:</strong> <?php echo htmlspecialchars($arr['dato']); ?> |
                    <strong>Tid:</strong> <?php echo htmlspecialchars($arr['tid']); ?> |
                    <strong>Sted:</strong> <?php echo htmlspecialchars($arr['sted']); ?> |
                    <strong>Type:</strong> <?php echo htmlspecialchars($arr['type']); ?> |
                    <strong>Beskrivelse:</strong> <?php echo htmlspecialchars($arr['beskrivelse']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Du har ingen registrerte arrangementer.</p>
    <?php endif; ?>

    <h3>Handlinger</h3>

<ul>
    <li><a href="add_trener_gruppe.php">Legg til deg selv i en gruppe</a></li>
    <li><a href="manage_trener_gruppe.php">Se/Fjern deg fra grupper</a></li>
    <li><a href="add_treningsgruppe.php">Opprett ny treningsgruppe</a></li>
    <li><a href="manage_treningsgrupper.php">Administrer dine treningsgrupper</a></li>
    <li><a href="add_arrangement.php">Opprett nytt arrangement</a></li>
    <li><a href="manage_arrangement.php">Administrer dine arrangementer</a></li>
    <li><a href="add_bootcamp_result.php">Legg til bootcampresultat</a></li>
    <li><a href="manage_bootcamp_result.php">Administrer bootcampresultater</a></li>
    <li><a href="add_friidrett_result.php">Legg til friidrettsresultat</a></li>
    <li><a href="manage_friidrett_result.php">Administrer friidrettsresultater</a></li>
</ul>


    <p><a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a></p>
</body>
</html>
