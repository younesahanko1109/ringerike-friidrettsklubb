<?php
session_start();
require '../supabase_connect.php';

// Sjekk om medlem er innlogget
if (!isset($_SESSION['medlem_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}

$medlem_id = $_SESSION['medlem_id'];

// Hent medlemmenes resultater og treningsøkter
$sql_friidrett = "SELECT dato, sted, ovelse, distanse, startnummer, resultat, plassering FROM FriidrettResultater WHERE medlem_id = :medlem_id";
$sql_bootcamp = "SELECT dato, sted, intensitet, ovelse, prestasjon FROM BootcampResultater WHERE medlem_id = :medlem_id";
$sql_trening = "SELECT ukedager, start_tid, slutt_tid, sted FROM Treningsokter WHERE medlem_id = :medlem_id";

$stmt_friidrett = $pdo->prepare($sql_friidrett);
$stmt_friidrett->execute([':medlem_id' => $medlem_id]);
$friidrett_resultater = $stmt_friidrett->fetchAll(PDO::FETCH_ASSOC);

$stmt_bootcamp = $pdo->prepare($sql_bootcamp);
$stmt_bootcamp->execute([':medlem_id' => $medlem_id]);
$bootcamp_resultater = $stmt_bootcamp->fetchAll(PDO::FETCH_ASSOC);

$stmt_trening = $pdo->prepare($sql_trening);
$stmt_trening->execute([':medlem_id' => $medlem_id]);
$treningsokter = $stmt_trening->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Medlemsinformasjon</title>
</head>
<body>
    <h2>Velkommen, <?php echo htmlspecialchars($_SESSION['navn'] = $member['navn']; ?>!</h2>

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

    <h3>Dine Treningsøkter</h3>
    <ul>
        <?php foreach ($treningsokter as $okt): ?>
            <li><?php echo "{$okt['ukedager']} - {$okt['start_tid']} til {$okt['slutt_tid']} på {$okt['sted']}"; ?></li>
        <?php endforeach; ?>
    </ul>

    <p><a href="../logout.php">Logg ut</a></p>
</body>
</html>
