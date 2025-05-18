<?php
session_start();
require '../supabase_connect.php';

// 1) Tving PDO til å kaste unntak ved feil
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 2) Sjekk at brukeren er logget inn
if (!isset($_SESSION['medlem_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}
$medlem_id = $_SESSION['medlem_id'];

// For å vise eventuelle feilmeldinger i toppen
$feilmelding = null;
$melding     = null;

// --- HENT NAVN + STATUS ---
try {
    $stmt = $pdo->prepare("
        SELECT navn, status 
          FROM Medlemmer 
         WHERE medlem_id = :medlem_id
    ");
    $stmt->execute([':medlem_id' => $medlem_id]);
    $md = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$md) {
        throw new Exception("Fant ingen rad i Medlemmer for medlem_id=$medlem_id");
    }
    $navn   = $md['navn'];
    $status = $md['status'];
} catch (Exception $e) {
    echo "<h2 style='color:red;'>Feil ved henting av medlemsdata:</h2>"
       . "<pre>{$e->getMessage()}\n"
       . print_r($pdo->errorInfo(), true)
       . "</pre>";
    exit;
}

// --- HÅNDTER EVENTUELL AVSLUTT-MEDLEMSKAP ---
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['avslutt_medlemskap'])) {
    try {
        if ($status === 'uaktiv') {
            $melding = "Medlemskapet ditt er allerede avsluttet.";
        } else {
            $stmt = $pdo->prepare("UPDATE Medlemmer SET status='uaktiv' WHERE medlem_id=:mid");
            $stmt->execute([':mid'=>$medlem_id]);
            $status = 'uaktiv';
            $melding = "Medlemskapet ditt er nå avsluttet.";
        }
    } catch (Exception $e) {
        $melding = "Noe gikk galt under avslutning av medlemskap: " . $e->getMessage();
    }
}

// --- HENT TRENINGSGRUPPE ---
try {
    $stmt = $pdo->prepare("
        SELECT g.kull, g.treningsdager, g.beskrivelse
          FROM Medlemmer m
          JOIN Treningsgrupper g ON m.gruppe_id=g.gruppe_id
         WHERE m.medlem_id=:mid
    ");
    $stmt->execute([':mid'=>$medlem_id]);
    $treningsgruppe = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $feilmelding = "Feil under henting av treningsgruppe: " . $e->getMessage();
    $treningsgruppe = null;
}

// --- HENT ARRANGEMENTER ---
// fjernet a.navn fra SELECT-listen
try {
    $stmt = $pdo->prepare("
        SELECT a.dato, a.tid, a.sted, a.type, a.beskrivelse
          FROM arrangement a
          JOIN medlem_arrangement ma ON a.arrangement_id=ma.arrangement_id
         WHERE ma.medlem_id=:mid
         ORDER BY a.dato ASC
    ");
    $stmt->execute([':mid'=>$medlem_id]);
    $arrangementer = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $feilmelding = "Feil under henting av arrangementer: " . $e->getMessage();
    $arrangementer = [];
}

// --- HENT FRIIDRETT ---
try {
    $stmt = $pdo->prepare("
        SELECT dato, sted, ovelse, distanse, startnummer, resultat, plassering
          FROM FriidrettResultater
         WHERE medlem_id=:mid
    ");
    $stmt->execute([':mid'=>$medlem_id]);
    $friidrett_resultater = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $feilmelding = "Feil under henting av friidrettsresultater: " . $e->getMessage();
    $friidrett_resultater = [];
}

// --- HENT BOOTCAMP ---
try {
    $stmt = $pdo->prepare("
        SELECT dato, sted, intensitet, ovelse, prestasjon
          FROM BootcampResultater
         WHERE medlem_id=:mid
    ");
    $stmt->execute([':mid'=>$medlem_id]);
    $bootcamp_resultater = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $feilmelding = "Feil under henting av bootcamp-resultater: " . $e->getMessage();
    $bootcamp_resultater = [];
}

// --- HENT BETALINGER ---
try {
    $stmt = $pdo->prepare("
        SELECT * 
          FROM betalinger 
         WHERE medlem_id=:mid
         ORDER BY betalingsfrist DESC
    ");
    $stmt->execute([':mid'=>$medlem_id]);
    $betalinger = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $feilmelding = "Feil under henting av betalinger: " . $e->getMessage();
    $betalinger = [];
}
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
			    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Medlemsinformasjon</title>
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <style>
	h1,
h2 {
    text-align: center;
    font-weight: bold;
}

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
  margin-bottom: 2.9rem;   /* gir 2.5rem (ca. 40px) ekstra luft under hver seksjon */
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
@media (max-width: 768px) {
    body {
        padding: 0 2px;
    }

    h1, h2 {
        font-size: 1.2rem !important;
        margin-top: 58px !important;
        margin-bottom: 18px !important;
        text-align: center;
    }

    .section-box {
        padding: 10px 4px;
        margin-top: 16px;
        margin-bottom: 1.5rem;
        border-radius: 8px;

        /* NYTT: Sentrer innholdet */
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .section-box h3 {
        font-size: 1rem;
        margin-bottom: 10px;
        margin-top: 0;
    }

    .table-responsive {
        width: 100%;
        display: flex;                  /* Nytt: flexbox */
        justify-content: center;        /* NYTT: Sentrer tabellen horisontalt */
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        font-size: 0.92rem;
        margin-top: 12px;
        width: auto;                    /* NYTT: Ikke tving til 100% */
        min-width: 320px;               /* Mindre min-width */
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
        display: block;
        overflow-x: auto;
    }

    th, td {
        padding: 7px 8px;
        white-space: nowrap;
    }

    /* OPPDATERT: Smalere, sentrerte knapper */
    .avslutt-btn, .logout-btn {
        min-width: 100px;
        max-width: 120px;
        width: 70vw;
        margin: 16px 0 0 0;
        display: block;
        font-size: 0.77rem;
        padding: 8px 0;
        text-align: center;
    }

    /* Gir ekstra margin under siste knapp hvis ønskelig */
    .logout-btn {
        margin-top: 10px;
        margin-bottom: 24px;
    }
}


    </style>
</head>

<body>
<h1 class="display-4 text-center mt-5">Velkommen, <?= htmlspecialchars($navn) ?>!</h1>

  <?php if ($melding): ?>
    <p class="melding"><?= htmlspecialchars($melding) ?></p>
  <?php endif; ?>
  <?php if ($feilmelding): ?>
    <p class="melding"><?= htmlspecialchars($feilmelding) ?></p>
  <?php endif; ?>

  <div class="section-box">
  <h3>Din Treningsgruppe</h3>
  <?php if ($treningsgruppe): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-success text-center">
          <tr>
            <th>Kull</th>
            <th>Treningsdager</th>
            <th>Beskrivelse</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?= htmlspecialchars($treningsgruppe['kull']) ?></td>
            <td><?= htmlspecialchars($treningsgruppe['treningsdager']) ?></td>
            <td><?= htmlspecialchars($treningsgruppe['beskrivelse']) ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p>Du er ikke registrert i en treningsgruppe.</p>
  <?php endif; ?>
</div>

<div class="section-box">
  <h3>Dine Kommende Arrangementer</h3>
  <?php if (!empty($arrangementer)): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-success text-center">
          <tr>
            <th>Dato</th>
            <th>Tid</th>
            <th>Sted</th>
            <th>Type</th>
            <th>Beskrivelse</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($arrangementer as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['dato']) ?></td>
            <td><?= htmlspecialchars($a['tid']) ?></td>
            <td><?= htmlspecialchars($a['sted']) ?></td>
            <td><?= htmlspecialchars($a['type']) ?></td>
            <td><?= htmlspecialchars($a['beskrivelse']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p>Du har ingen registrerte arrangementer.</p>
  <?php endif; ?>
</div>

<div class="section-box">
  <h3>Dine Friidrett-resultater</h3>
  <?php if (!empty($friidrett_resultater)): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-success text-center">
          <tr>
            <th>Dato</th>
            <th>Øvelse</th>
            <th>Distanse (m)</th>
            <th>Startnr.</th>
            <th>Resultat</th>
            <th>Plassering</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($friidrett_resultater as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['dato']) ?></td>
            <td><?= htmlspecialchars($r['ovelse']) ?></td>
            <td class="text-center"><?= htmlspecialchars($r['distanse']) ?></td>
            <td class="text-center"><?= htmlspecialchars($r['startnummer']) ?></td>
            <td class="text-center"><?= htmlspecialchars($r['resultat']) ?></td>
            <td class="text-center"><?= htmlspecialchars($r['plassering']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p>Du har ingen registrerte friidrettsresultater.</p>
  <?php endif; ?>
</div>

<div class="section-box">
  <h3>Dine Bootcamp-resultater</h3>
  <?php if (!empty($bootcamp_resultater)): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-success text-center">
          <tr>
            <th>Dato</th>
            <th>Øvelse</th>
            <th>Intensitet</th>
            <th>Prestasjon</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bootcamp_resultater as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['dato']) ?></td>
            <td><?= htmlspecialchars($b['ovelse']) ?></td>
            <td class="text-center"><?= htmlspecialchars($b['intensitet']) ?></td>
            <td class="text-center"><?= htmlspecialchars($b['prestasjon']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p>Du har ingen registrerte bootcamp-resultater.</p>
  <?php endif; ?>
</div>


  <div class="section-box">
    <h3>Dine Betalinger</h3>
    <?php if ($betalinger): ?>
      <table>
        <tr>
          <th>ID</th><th>Beløp</th><th>Frist</th><th>Status</th><th>KID</th><th>Fakturadato</th>
        </tr>
        <?php foreach ($betalinger as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['betaling_id']) ?></td>
            <td><?= htmlspecialchars($b['belop']) ?> kr</td>
            <td><?= htmlspecialchars($b['betalingsfrist']) ?></td>
<td>
  <?php
    $status = strtolower($b['status']);
    $class = '';
    if ($status === 'betalt' || $status === 'fullført') {
        $class = 'status-betalt';
    } elseif ($status === 'ventende') {
        $class = 'status-ventende';
    } elseif ($status === 'avbrutt' || $status === 'uaktiv') {
        $class = 'status-avbrutt';
    }
  ?>
  <span class="<?= $class ?>">
    <?= htmlspecialchars($b['status']) ?>
  </span>
</td>
            <td><?= htmlspecialchars($b['kid_nr']) ?></td>
            <td><?= htmlspecialchars(substr($b['fakturadato'],0,10)) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p>Du har ingen registrerte betalinger.</p>
    <?php endif; ?>
  </div>



  <p style="margin-top:2rem;">
    <a href="../logout.php" class="logout-btn">Logg ut</a>
  </p>
    <form method="POST" onsubmit="return confirm('Avslutte medlemskap?');">
    <button type="submit" name="avslutt_medlemskap" class="avslutt-btn">
      Avslutt medlemskap
    </button>
  </form>
</body>
</html>