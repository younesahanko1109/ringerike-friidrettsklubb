<?php
session_start();
require '../supabase_connect.php';

if (!isset($_SESSION['medlem_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}

$medlem_id = $_SESSION['medlem_id'];

// Hent medlemsstatus
$status_sql = "SELECT status FROM Medlemmer WHERE medlem_id = :medlem_id";
$stmt_status = $pdo->prepare($status_sql);
$stmt_status->execute([':medlem_id' => $medlem_id]);
$medlemsdata = $stmt_status->fetch(PDO::FETCH_ASSOC);
$status = $medlemsdata['status'] ?? null;

$melding = null;

// Håndter avslutning
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avslutt_medlemskap'])) {
    if ($status === 'uaktiv') {
        $melding = "Medlemskapet ditt er allerede avsluttet.";
    } else {
        $update_sql = "UPDATE Medlemmer SET status = 'uaktiv' WHERE medlem_id = :medlem_id";
        $stmt = $pdo->prepare($update_sql);
        $stmt->execute([':medlem_id' => $medlem_id]);
        $status = 'uaktiv';
        $melding = "Medlemskapet ditt er nå avsluttet.";
    }
}

// Hent resultater og treningsgruppe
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
    <style>
        .avslutt-btn {
            background-color: #c0392b;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }

        .avslutt-btn:hover {
            background-color: #e74c3c;
        }

        .melding {
            margin-top: 15px;
            color: #b22222;
            font-weight: bold;
        }

        .logout-link {
            margin-top: 30px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h2>Velkommen, <?php echo htmlspecialchars($_SESSION['brukernavn']); ?>!</h2>

    <?php if ($melding): ?>
        <p class="melding"><?php echo htmlspecialchars($melding); ?></p>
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
        <button type="submit" class="avslutt-btn">Avslutt medlemskap</button>
    </form>

    <p class="logout-link"><a href="../logout.php">Logg ut</a></p>
</body>
</html>
