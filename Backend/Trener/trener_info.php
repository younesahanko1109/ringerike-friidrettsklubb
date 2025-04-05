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

    <h3>Handlinger</h3>
    <ul>
		<li><a href="../Admin/add_trener_gruppe.php">Legg til deg selv i en gruppe</a></li>
		<li><a href="../Admin/manage_trener_gruppe.php">Se/Fjern deg fra grupper</a></li>
		<li><a href="../Admin/add_treningsgruppe.php">Opprett ny treningsgruppe</a></li>
		<li><a href="../Admin/manage_treningsgrupper.php">Administrer alle treningsgrupper</a></li>

    </ul>

    <p><a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a></p>
</body>
</html>
