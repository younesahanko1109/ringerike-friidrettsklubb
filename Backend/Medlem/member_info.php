<?php
session_start();
require '../supabase_connect.php';

if (!isset($_SESSION['medlem_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}

$medlem_id = $_SESSION['medlem_id'];

try {
    $status_sql = "SELECT navn, status FROM Medlemmer WHERE medlem_id = :medlem_id";
    $stmt_status = $pdo->prepare($status_sql);
    $stmt_status->execute([':medlem_id' => $medlem_id]);
    $medlemsdata = $stmt_status->fetch(PDO::FETCH_ASSOC);
    $status = $medlemsdata['status'] ?? null;
    $navn = $medlemsdata['navn'] ?? 'ukjent medlem';
} catch (Exception $e) {
    $status = null;
    $navn = 'ukjent medlem';
    $feilmelding = "Kunne ikke hente medlemsstatus og navn.";
}

$melding = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avslutt_medlemskap'])) {
    try {
        if ($status === 'uaktiv') {
            $melding = "Medlemskapet ditt er allerede avsluttet.";
        } else {
            $update_sql = "UPDATE Medlemmer SET status = 'uaktiv' WHERE medlem_id = :medlem_id";
            $stmt = $pdo->prepare($update_sql);
            $stmt->execute([':medlem_id' => $medlem_id]);
            $status = 'uaktiv';
            $melding = "Medlemskapet ditt er nå avsluttet.";
        }
    } catch (Exception $e) {
        $melding = "Noe gikk galt under avslutning av medlemskap.";
    }
}

try {
    $sql_friidrett = "SELECT dato, sted, ovelse, distanse, startnummer, resultat, plassering FROM FriidrettResultater WHERE medlem_id = :medlem_id";
    $stmt_friidrett = $pdo->prepare($sql_friidrett);
    $stmt_friidrett->execute([':medlem_id' => $medlem_id]);
    $friidrett_resultater = $stmt_friidrett->fetchAll(PDO::FETCH_ASSOC);

    $sql_bootcamp = "SELECT dato, sted, intensitet, ovelse, prestasjon FROM BootcampResultater WHERE medlem_id = :medlem_id";
    $stmt_bootcamp = $pdo->prepare($sql_bootcamp);
    $stmt_bootcamp->execute([':medlem_id' => $medlem_id]);
    $bootcamp_resultater = $stmt_bootcamp->fetchAll(PDO::FETCH_ASSOC);

    $sql_treningsgruppe = "SELECT Treningsgrupper.kull, Treningsgrupper.treningsdager, Treningsgrupper.beskrivelse 
                           FROM Medlemmer 
                           JOIN Treningsgrupper ON Medlemmer.gruppe_id = Treningsgrupper.gruppe_id 
                           WHERE Medlemmer.medlem_id = :medlem_id";
    $stmt_treningsgruppe = $pdo->prepare($sql_treningsgruppe);
    $stmt_treningsgruppe->execute([':medlem_id' => $medlem_id]);
    $treningsgruppe = $stmt_treningsgruppe->fetch(PDO::FETCH_ASSOC);

    $sql_arrangement = "SELECT a.navn, a.dato, a.tid, a.sted, a.type, a.beskrivelse
                        FROM arrangement a
                        JOIN medlem_arrangement ma ON a.arrangement_id = ma.arrangement_id
                        WHERE ma.medlem_id = :medlem_id
                        ORDER BY a.dato ASC";
    $stmt_arrangement = $pdo->prepare($sql_arrangement);
    $stmt_arrangement->execute([':medlem_id' => $medlem_id]);
    $arrangementer = $stmt_arrangement->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $friidrett_resultater = [];
    $bootcamp_resultater = [];
    $treningsgruppe = null;
    $arrangementer = [];
    $feilmelding = "Feil under henting av resultater.";
}

try {
    $sql_betalinger = "SELECT * FROM betalinger WHERE medlem_id = :medlem_id ORDER BY betalingsfrist DESC";
    $stmt_betalinger = $pdo->prepare($sql_betalinger);
    $stmt_betalinger->execute([':medlem_id' => $medlem_id]);
    $betalinger = $stmt_betalinger->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $betalinger = [];
    $feilmelding = "Kunne ikke hente betalingsinformasjon.";
}
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <title>Medlemsinformasjon</title>
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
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

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        background-color: white;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    th,
    td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #d8f0de;
        /* lys grønn lignende bilde 2 */
        color: #333;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #eef8f1;
    }

    .status-ventende {
        color: orange;
        font-weight: bold;
    }

    .status-betalt,
    .status-fullført {
        color: green;
        font-weight: bold;
    }

    .status-avbrutt,
    .status-uaktiv {
        color: red;
        font-weight: bold;
    }

    .section-box {
        background-color: white;
        padding: 20px;
        margin-top: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .section-box h3 {
        margin-top: 0;
        color: #2c3e50;
    }

    .center-text {
        text-align: center;
    }

    .logout-btn {
        background-color: #0056b3;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        transition: background-color 0.3s ease;
    }

    .logout-btn:hover {
        color: #0056b3;
        background-color: #ffcc00;
    }

    .logout-link {
        margin-top: 30px;
        display: inline-block;
    }
    </style>
</head>

<body>
    <h2 class="center-text">
        Velkommen,
        <?php echo htmlspecialchars($navn); ?>!
    </h2>

    <?php if (!empty($melding)): ?>
    <p class="melding"><?php echo htmlspecialchars($melding); ?></p>
    <?php endif; ?>
    <?php if (!empty($feilmelding)): ?>
    <p class="melding"><?php echo htmlspecialchars($feilmelding); ?></p>
    <?php endif; ?>

    <div class="section-box">
        <h3>Din Treningsgruppe</h3>
        <?php if ($treningsgruppe): ?>
        <p>
            <strong>Gruppenavn:</strong>
            <?php echo $treningsgruppe['kull']; ?>
        </p>
        <p>
            <strong>Treningstider:</strong>
            <?php echo $treningsgruppe['treningsdager']; ?>
        </p>
        <p>
            <strong>Beskrivelse:</strong>
            <?php echo $treningsgruppe['beskrivelse']; ?>
        </p>
        <?php else: ?>
        <p>Du er ikke registrert i en treningsgruppe.</p>
        <?php endif; ?>
    </div>

    <div class="section-box">
        <h3>Dine Kommende Arrangementer</h3>
        <?php if (!empty($arrangementer)): ?>
        <?php foreach ($arrangementer as $arr): ?>
        <p>
            <?php echo "{$arr['dato']} {$arr['tid']} - {$arr['navn']} - Sted: {$arr['sted']} - Type: {$arr['type']} - Beskrivelse: {$arr['beskrivelse']}"; ?>
        </p>
        <?php endforeach; ?>
        <?php else: ?>
        <p>Du har ingen registrerte arrangementer.</p>
        <?php endif; ?>
    </div>

    <div class="section-box">
        <h3>Dine Friidrettsresultater</h3>
        <?php if (!empty($friidrett_resultater)): ?>
        <?php foreach ($friidrett_resultater as $resultat): ?>
        <p>
            <?php echo "{$resultat['dato']} - {$resultat['ovelse']} - Sted: {$resultat['sted']} - Distanse: {$resultat['distanse']}m - Startnummer: {$resultat['startnummer']} - Resultat: {$resultat['resultat']} sek - Plassering: {$resultat['plassering']}"; ?>
        </p>
        <?php endforeach; ?>
        <?php else: ?>
        <p>Du har ingen registrerte friidrettsresultater.</p>
        <?php endif; ?>
    </div>

    <div class="section-box">
        <h3>Dine Bootcamp-resultater</h3>
        <?php if (!empty($bootcamp_resultater)): ?>
        <?php foreach ($bootcamp_resultater as $resultat): ?>
        <p>
            <?php echo "{$resultat['dato']} - {$resultat['ovelse']} - Sted: {$resultat['sted']} - Intensitet: {$resultat['intensitet']} - Prestasjon: {$resultat['prestasjon']}"; ?>
        </p>
        <?php endforeach; ?>
        <?php else: ?>
        <p>Du har ingen registrerte bootcamp-resultater.</p>
        <?php endif; ?>
    </div>

    <h3>Dine Betalinger</h3>
    <?php if (!empty($betalinger)): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Beløp</th>
            <th>Betalingsfrist</th>
            <th>Status</th>
            <th>Kontonummer</th>
            <th>KID-nr</th>
            <th>Fakturadato</th>
        </tr>
        <?php foreach ($betalinger as $betaling): ?>
        <?php $status_klasse = match ($betaling['status']) {
            'ventende' =>
      'status-ventende', 'fullført', 'betalt' => 'status-betalt', 'avbrutt',
      'uaktiv' => 'status-avbrutt', default => '', }; ?>
        <tr>
            <td><?php echo htmlspecialchars($betaling['betaling_id']); ?></td>
            <td>
                <?php echo htmlspecialchars($betaling['belop']); ?>
                kr
            </td>
            <td><?php echo htmlspecialchars($betaling['betalingsfrist']); ?></td>
            <td class="<?php echo $status_klasse; ?>">
                <?php echo htmlspecialchars($betaling['status']); ?>
            </td>
            <td><?php echo htmlspecialchars($betaling['kontonummer']); ?></td>
            <td><?php echo htmlspecialchars($betaling['kid_nr']); ?></td>
            <td><?php echo substr($betaling['fakturadato'], 0, 10); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p>Du har ingen registrerte betalinger.</p>
    <?php endif; ?>

    <form method="POST" onsubmit="return confirm('Er du sikker på at du vil avslutte medlemskapet ditt?');">
        <input type="hidden" name="avslutt_medlemskap" value="1" />
        <button type="submit" class="avslutt-btn">Avslutt medlemskap</button>
    </form>

    <div style="margin-top: 15px">
        <a href="../logout.php" class="logout-btn">Logg ut</a>
    </div>
</body>

</html>