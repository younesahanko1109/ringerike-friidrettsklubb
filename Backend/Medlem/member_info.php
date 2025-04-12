<?php
session_start();
require '../supabase_connect.php';

if (!isset($_SESSION['medlem_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}

$medlem_id = $_SESSION['medlem_id'];

// Håndter avslutning av medlemskap
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avslutt_medlemskap'])) {
    $update_sql = "UPDATE Medlemmer SET status = 'uaktiv' WHERE medlem_id = :medlem_id";
    $stmt = $pdo->prepare($update_sql);
    $stmt->execute([':medlem_id' => $medlem_id]);
    $status_oppdatert = true;
}

// Hent resultater og gruppe
$sql_friidrett = "SELECT dato, sted, ovelse, distanse, startnummer, resultat, plassering FROM FriidrettResultater WHERE medlem_id = :medlem_id";
$sql_bootcamp = "SELECT dato, sted, intensitet, ovelse, prestasjon FROM BootcampResultater WHERE medlem_id = :medlem_id";
$sql_treningsgruppe = "SELECT Treningsgrupper.kull, Treningsgrupper.treningsdager, Treningsgrupper.beskrivelse 
                        FROM Medlemmer 
                        JOIN Treningsgrupper ON Medlemmer.gruppe_id = Treningsgrupper.gruppe_id 
                        WHERE Medlemmer.medlem_id = :medlem_id";

$stmt_friidrett = $pdo->prepare($sql_friidrett);
$stmt_friidrett->execute([':medlem_id' => $medlem_id]);
$friidrett_resultater = $stmt_friidrett->fetchAll(PDO::FETCH_ASSOC);

$stmt_bootcamp = $pdo->prepare($sql_bootcamp);
$stmt_bootcamp->execute([':medlem_id' => $medlem_id]);
$bootcamp_resultater = $stmt_bootcamp->fetchAll(PDO::FETCH_ASSOC);

$stmt_treningsgruppe = $pdo->prepare($sql_treningsgruppe);
$stmt_treningsgruppe->execute([':medlem_id' => $medlem_id]);
$treningsgruppe = $stmt_treningsgruppe->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Medlemsinformasjon</title>
</head>
<body>
    <h2>Velkommen, <?php echo htmlspecialchars($_SESSION['brukernavn']); ?>!</h2>

    <?php if (!empty($status_oppdatert)): ?>
        <p style="color: red;"><strong>Medlemskapet ditt er nå avsluttet.</strong></p>
    <?php endif; ?>

    <h3>Dine Friidrettsresultater</h3>
    <ul>
        <?php foreach ($friidrett_resultater as $resultat): ?>
            <li><?php echo "{$resultat['dato']} - {$resultat['ovelse']} - Sted: {$resultat['sted']} - Distanse: {$resultat['distanse']}m - Startnummer: {$resultat['startnummer']} - Resultat: {$resultat['resultat']} sek - Plassering: {$resultat['plassering']}"; ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Dine Bootcamp-resultater</h3>
    <ul>
        <?php foreach ($bootcamp_resultater as $resultat): ?>
            <li><?php echo "{$resultat['dato']} - {$resultat['ovelse']} - Sted: {$resultat['sted']} - Intensitet: {$resultat['intensitet']} - Prestasjon: {$resultat['prestasjon']}"; ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Din Treningsgruppe</h3>
    <?php if ($treningsgruppe): ?>
        <p><strong>Gruppenavn:</strong> <?php echo $treningsgruppe['kull']; ?></p>
        <p><strong>Treningstider:</strong> <?php echo $treningsgruppe['treningsdager']; ?></p>
        <p><strong>Beskrivelse:</strong> <?php echo $treningsgruppe['beskrivelse']; ?></p>
    <?php else: ?>
        <p>Du er ikke registrert i en treningsgruppe.</p>
    <?php endif; ?>

    <form method="POST" onsubmit="return confirm('Er du sikker på at du vil avslutte medlemskapet ditt?');">
        <input type="hidden" name="avslutt_medlemskap" value="1">
        <button type="submit" style="color: white; background-color: red; padding: 10px; border: none; border-radius: 5px;">Avslutt medlemskap</button>
    </form>

    <p><a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a></p>
</body>
</html>
