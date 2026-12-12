<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

// 1) Hent søk og sidetall
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page   = isset($_GET['page'])   ? max((int)$_GET['page'], 1) : 1;

// 2) Sett limit = 10, regn ut offset
$limit  = 10;
$offset = ($page - 1) * $limit;

// 3) Bygg WHERE‐bit om søk er utført
$whereParts = [];
$params     = [];

if ($search !== '') {
    if (ctype_digit($search)) {
        // Eksakt ID-match
        $whereParts[]       = 'gruppe_id = :idExact';
        $params[':idExact'] = (int)$search;
    } else {
        // Partielt søk på kull
        $whereParts[]       = 'kull ILIKE :f';
        $params[':f']       = "%{$search}%";
    }
}

$where = $whereParts
    ? 'WHERE ' . implode(' AND ', $whereParts)
    : '';

// 4) Tell opp totalen (for å finne antall sider)
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM treningsgrupper $where");
foreach ($params as $k => $v) {
    $type = ($k === ':idExact' ? PDO::PARAM_INT : PDO::PARAM_STR);
    $countStmt->bindValue($k, $v, $type);
}
$countStmt->execute();
$totalCount = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($totalCount / $limit);

// 5) Hent de 10 radene for aktuell side
$sql = "
    SELECT *
      FROM treningsgrupper
    $where
    ORDER BY gruppe_id ASC
    LIMIT :limit
   OFFSET :offset
";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $type = ($k === ':idExact' ? PDO::PARAM_INT : PDO::PARAM_STR);
    $stmt->bindValue($k, $v, $type);
}
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

// 💡 Hent alle trenere én gang (utenfor løkken for ytelse)
$alle_trenere = $pdo->query("SELECT trener_id, navn FROM Trenere ORDER BY navn ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrer Treningsgrupper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png">
<style>
/* Reset og grunnleggende styling */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    left: -260px;
    top: 0;
    height: 100vh;
    width: 260px;
    background-color: #2c3e50;
    color: white;
    padding: 20px;
    transition: left 0.3s ease;
    z-index: 1000;
    overflow-y: auto;
}
.sidebar.active { left: 0; }
.sidebar h4 { margin-bottom: 20px; font-weight: bold; }
.sidebar a { display: block; color: white; text-decoration: none; padding: 10px 0; transition: color 0.3s; }
.sidebar a:hover { color: #1abc9c; text-decoration: underline; }
.accordion-button:focus { box-shadow: none; outline: none; }

/* HAMBURGER */
.hamburger {
    position: absolute;
    top: 50px;
    left: 20px;
    background-color: #2c3e50;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    z-index: 1101;
    cursor: pointer;
}
.hamburger:hover {
    background-color: #1abc9c;
    color: white;
}


.hamburger.hidden { display: none; }

/* FLYTT INNHOLD NÅR SIDEBAR ÅPNES */
.sidebar.active ~ .content {
    margin-left: 260px;
}
/* Styling for trener-checkboxer */
.trener-checkbox-label { 
    display: flex;
    align-items: center;
    font-size: 0.92rem;   /* Normal/litt mindre tekst */
    font-weight: normal;
    margin-bottom: 4px;
    gap: 1px;
    width: 100%;  /* Fyller boksen */
    white-space: nowrap; /* Holder navnet på en linje */
}

.trener-checkbox-label input[type="checkbox"] {
    width: 15px;
    height: 15px;
    margin-right: 2px;
}

.trenere-scrollbox {
    max-height: 60px;      /* Lav boks */
    width: 100%;           /* Alltid 100% av cellen */
    min-width: 100px;      /* Så den aldri blir usynlig smal */
    overflow-y: auto;      /* Kun vertikal scroll */
    overflow-x: hidden;    /* Ingen horisontal scroll! */
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #fff;
    padding: 4px 4px;
    box-sizing: border-box;
}


/* INNHOLD */
.content {
    margin-left: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
    text-align: center;
    transition: margin-left 0.3s ease;
}
.content { padding-top: 3rem; }
.content h2 { margin-bottom: 1.5rem; }

/* TABELLSTYLING */
.table-wrapper {
    position: relative;
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    overflow-x: auto;
    padding-top: 1rem;
}
.table-wrapper .search-form {
    position: absolute;
    top: 0;
    right: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: none !important;
    box-shadow: none !important;
    border: none !important;
    padding: 0;
    /* Økt luft under søkefeltet */
    margin-bottom: 3rem;
    z-index: 10;
}
.table-wrapper table {
    width: 100%;
    table-layout: auto;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
    /* Økt luft over tabellen */
    margin-top: 3rem;
}

th {
    background-color: #1abc9c;
    color: white;
    padding: 12px 15px;
    font-size: 16px;
    font-weight: bold;
    text-align: left;
}

td {
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

td:last-child {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

/* Fyldige knapper i tabellen */
.table-wrapper td:last-child .btn {
    width: 95%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    border-radius: 0.5rem;
    margin-left: 20%;
}

/* INPUT, SELECT, BUTTON */
input, select {
    padding: 6px;
    margin-top: 4px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    width: 100%;
    min-width: 160px;
    max-width: 220px;
    box-sizing: border-box;
}

.button-group .btn {
    background-color: #1abc9c !important;
    color: white !important;
    border: none;
    box-shadow: none;
}
.button-group .btn:hover,
.button-group .btn:focus {
    background-color: #17a589 !important;
}
.button-group {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 1rem;
}
.button-group .btn { margin: 0; }

.pagination {
  display: flex;
  flex-wrap: wrap;
  justify-content: end; /* eller center om du vil ha den midtstilt */
  gap: 0.25rem;
  margin-top: 2rem;
  margin-bottom: 2rem;
}

.pagination .page-item {
  display: inline;
}

.pagination .page-link {
  color: #0d6efd;
  background-color: #fff;
  border: 1px solid #dee2e6;
  padding: 0.4rem 0.75rem;  /* ← Høyere enn nyhetssiden */
  font-size: 0.875rem;
  border-radius: 0.25rem;
  font-weight: 500;
  line-height: 1;            /* smal høyde */
  text-decoration: none;
  transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
}

.pagination .page-link:hover {
  background-color: #e9ecef;
}

.pagination .page-item.active .page-link {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}

.pagination .page-item.disabled .page-link {
  color: #6c757d;
  background-color: #f8f9fa;
  border-color: #dee2e6;
  pointer-events: none;
}

/* SKJEMA */
form {
    max-width: 600px;
    min-width: 600px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* RESPONSIVE BRYTPUNKTER */
@media (max-width: 768px) {
    html, body {
        overflow-x: hidden;
        max-width: 100vw;
    }
    .sidebar {
        width: 100%;
        left: -100%;
        padding-top: 100px;
    }
    .sidebar.active { left: 0; }
    .hamburger { top: 35px; left: 16px; }
    .hamburger.hidden { display: block; }

    .content {
        padding: 10px;
        margin-left: 0 !important;
        justify-content: flex-start !important;
        padding-top: 70px !important;
    }
    .content h2 { margin-bottom: 1rem; }

    form {
        width: 100%;
        max-width: 90%;
        padding: 20px;
    }
     /* === SØKEFELT UNDER TITTEL === */
  .table-wrapper {
    padding-top: 0.5rem;
    overflow-x: auto;
  }

  .table-wrapper .search-form {
    position: static !important;
    width: 100% !important;
    display: flex !important;
    flex-wrap: wrap;
    justify-content: flex-start !important;
    margin: 1rem 0;
    background: none;
    box-shadow: none;
  }

  .table-wrapper .search-form.d-flex {
    justify-content: flex-start !important;
  }

  .table-wrapper .search-form input.form-control {
    flex: none;
    width: 200px !important;
    max-width: 60% !important;
    padding: 0.375rem 0.75rem;
    font-size: 0.9rem;
  }

.table-wrapper .search-form .btn {
  flex: none;
  width: auto !important;
  padding: 0.375rem 0.75rem;
  font-size: 0.9rem;
  margin-top: 12px; /* 👈 dytt knappen litt ned */
  white-space: nowrap;
}
    .content .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>

</head>

<body>
    <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    <div class="sidebar" id="sidebar">
        <h4 class="text-white">Meny</h4>
        <div class="accordion accordion-flush" id="sidebarAccordion">
            <!-- Medlemmer -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseMedlemmer">
                        Medlemmer
                    </button>
                </h2>
                <div id="collapseMedlemmer" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_members.php" class="d-block text-white mb-1">Legg til Medlem</a>
                        <a href="add_payment.php" class="d-block text-white mb-1">Legg til Betaling</a>
                        <a href="manage_members.php" class="d-block text-white mb-1">Administrer Medlemmer</a>
                        <a href="manage_medlem_soknad.php" class="d-block text-white mb-1">Medlemsforespørsler</a>
                        <a href="manage_payments.php" class="d-block text-white">Administrer Betalinger</a>
                    </div>
                </div>
            </div>
            <!-- Arrangementer -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseArrangementer">
                        Arrangementer
                    </button>
                </h2>
                <div id="collapseArrangementer" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_arrangement.php" class="d-block text-white mb-1">Legg til Arrangement</a>
                        <a href="add_bootcamp_result.php" class="d-block text-white mb-1">Legg til Bootcamp-resultat</a>
                        <a href="add_friidrett_result.php" class="d-block text-white mb-1">Legg til
                            Friidrett-resultat</a>
                        <a href="add_member_arrangement.php" class="d-block text-white mb-1">Legg til Medlem i
                            Arrangement</a>
                        <a href="manage_arrangement.php" class="d-block text-white mb-1">Administrer Arrangement</a>
                        <a href="manage_bootcamp_result.php" class="d-block text-white mb-1">Administrer
                            Bootcamp-resultat</a>
                        <a href="manage_friidrett_result.php" class="d-block text-white mb-1">Administrer
                            Friidrett-resultat</a>
                        <a href="manage_member_arrangement.php" class="d-block text-white">Administrer deltakere</a>
                    </div>
                </div>
            </div>
            <!-- Grupper og Trenere -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseGrupper">
                        Grupper og Trenere
                    </button>
                </h2>
                <div id="collapseGrupper" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_trener.php" class="d-block text-white mb-1">Legg til Trener</a>
                        <a href="add_treningsgruppe.php" class="d-block text-white mb-1">Legg til Treningsgruppe</a>
                        <a href="manage_trenere.php" class="d-block text-white mb-1">Administrer Trenere</a>
                        <a href="manage_treningsgrupper_oversikt.php"
                            class="d-block text-white mb-1">Treningsgruppeoversikt</a>
                        <a href="manage_treningsgrupper.php" class="d-block text-white">Administrer Treningsgrupper</a>
                    </div>
                </div>
            </div>
            <!-- Administrator -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseAdmin">
                        Administrator
                    </button>
                </h2>
                <div id="collapseAdmin" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_admin.php" class="d-block text-white mb-1">Legg til Admin</a>
                        <a href="Nyheter/add_nyheter.php" class="d-block text-white mb-1">Legg til Nyhet</a>
                        <a href="manage_admin.php" class="d-block text-white mb-1">Administrer Admin</a>
                        <a href="Nyheter/manage_nyheter.php" class="d-block text-white">Administrer Nyheter</a>
                    </div>
                </div>
            </div>
        </div>
						<a href="start_side.php" class="d-block text-white px-3 mt-3">
    <i class="fas fa-user-shield me-2"></i>Tilbake til Panel
</a>
        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

 <div class="content">
  <h2>Administrer Treningsgrupper</h2>

  <div class="table-wrapper">
    <!-- SØKEFELT -->
    <form method="get" class="search-form d-flex justify-content-end mb-3">
      <input
        type="text"
        name="search"
        value="<?= htmlspecialchars($search) ?>"
        placeholder="Søk etter ID eller Kull"
        class="form-control form-control-sm"
        style="max-width:200px;"
      >
      <button type="submit" class="btn btn-sm btn-primary ms-2">Søk</button>
      <?php if ($search !== ''): ?>
        <a href="manage_treningsgrupper.php" class="btn btn-sm btn-secondary ms-2">Vis alle</a>
      <?php endif; ?>
    </form>

    <!-- FEILMELDING -->
    <?php if (isset($_SESSION['error'])): ?>
      <p style="color:red; font-weight:bold;"><?= htmlspecialchars($_SESSION['error']) ?></p>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

             <!-- TABELL -->
<!-- TABELL -->
<!-- TABELL -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Kull</th>
            <th>Treningsdager</th>
            <th>Beskrivelse</th>
            <th>Trenere</th>
            <th>Handling</th>
        </tr>
    </thead>
    <tbody>
<?php foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row): ?>
    <tr>
        <form action="process_treningsgruppe.php" method="POST" class="d-flex">
            <td class="align-middle"><?= $row['gruppe_id'] ?></td>
            <td>
                <input
                    type="text"
                    name="kull"
                    value="<?= htmlspecialchars($row['kull']) ?>"
                    required
                    class="form-control form-control-sm"
                >
            </td>
            <td>
                <input
                    type="text"
                    name="treningsdager"
                    value="<?= htmlspecialchars($row['treningsdager']) ?>"
                    required
                    class="form-control form-control-sm"
                >
            </td>
            <td>
                <input
                    type="text"
                    name="beskrivelse"
                    value="<?= htmlspecialchars($row['beskrivelse']) ?>"
                    class="form-control form-control-sm"
                >
            </td>
<td>
    <?php
    $gruppe_trenere_stmt = $pdo->prepare("SELECT trener_id FROM Trener_Gruppe WHERE gruppe_id = ?");
    $gruppe_trenere_stmt->execute([$row['gruppe_id']]);
    $valgte_trenere = array_column($gruppe_trenere_stmt->fetchAll(PDO::FETCH_ASSOC), 'trener_id');
    ?>
<div class="trenere-scrollbox">
  <?php foreach ($alle_trenere as $trener): ?>
    <label class="trener-checkbox-label">
      <input type="checkbox" name="trenere[]" value="<?= $trener['trener_id'] ?>"
        <?= in_array($trener['trener_id'], $valgte_trenere) ? 'checked' : '' ?>>
      <?= htmlspecialchars($trener['navn']) ?>
    </label>
  <?php endforeach; ?>
</div>

</td>

            <td class="d-flex gap-2">
                <input type="hidden" name="gruppe_id" value="<?= $row['gruppe_id'] ?>">
                <button type="submit" name="action" value="update" class="btn btn-warning">Oppdater</button>
                <button type="submit" name="action" value="delete" class="btn btn-danger"
                    onclick="return confirm('Er du sikker på at du vil slette denne gruppen?')">Slett</button>
            </td>
        </form>
    </tr>
<?php endforeach; ?>
</tbody>
</table>



    <!-- PAGINERING -->
    <nav aria-label="Sidepaginering" class="mt-4 w-100 d-flex justify-content-end">
      <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= max(1,$page-1) ?>">Forrige</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= min($totalPages,$page+1) ?>">Neste</a>
        </li>
      </ul>
    </nav>
  </div>

  <!-- HANDLINGSKNAPPER -->
  <div class="button-group mt-4">
    <a href="add_treningsgruppe.php" class="btn btn-primary me-2">Legg til ny gruppe</a>
    <a href="start_side.php" class="btn btn-secondary">Tilbake til forsiden</a>
  </div>
</div>

    <script>
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburgerBtn");

    function toggleSidebar() {
        sidebar.classList.toggle("active");
        hamburger.classList.add("hidden");
    }

    document.addEventListener("click", function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnHamburger = hamburger.contains(event.target);

        if (
            !isClickInsideSidebar &&
            !isClickOnHamburger &&
            sidebar.classList.contains("active")
        ) {
            sidebar.classList.remove("active");
            hamburger.classList.remove("hidden");
        }
    });
    </script>
</body>

</html>