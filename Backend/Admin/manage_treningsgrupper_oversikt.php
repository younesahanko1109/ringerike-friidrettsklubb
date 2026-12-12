<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

// 1) Les inn søket
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];
$where = '';
if ($search !== '') {
    $where = "WHERE CAST(tg.gruppe_id AS TEXT) LIKE :f OR t.navn ILIKE :f";
    $params[':f'] = "%{$search}%";
}

// Hent trenere‐data med søk
$sql_trenere = "
    SELECT tg.gruppe_id, g.kull, t.navn, t.telefon
    FROM Trener_Gruppe tg
    JOIN Trenere t ON tg.trener_id = t.trener_id
    JOIN Treningsgrupper g ON tg.gruppe_id = g.gruppe_id
    $where
    ORDER BY tg.gruppe_id, t.navn
";
$stmt_trenere = $pdo->prepare($sql_trenere);
foreach ($params as $k => $v) {
    $stmt_trenere->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt_trenere->execute();

// Gjør det samme for medlemmer
$where2 = '';
$params2 = [];
if ($search !== '') {
    $where2 = "WHERE CAST(m.gruppe_id AS TEXT) LIKE :f OR m.navn ILIKE :f";
    $params2[':f'] = "%{$search}%";
}
$sql_medlemmer = "
    SELECT m.gruppe_id, g.kull, m.navn, m.telefon, m.status
    FROM Medlemmer m
    JOIN Treningsgrupper g ON m.gruppe_id = g.gruppe_id
    $where2
    ORDER BY m.gruppe_id, m.navn
";
$stmt_medlemmer = $pdo->prepare($sql_medlemmer);
foreach ($params2 as $k => $v) {
    $stmt_medlemmer->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt_medlemmer->execute();
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
	    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Oversikt over Treningsgrupper</title>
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
    display: flex;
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

  /* Push content når sidebar er åpen */
  .sidebar.active ~ .content {
    margin-left: 260px;
  }

  /* INNHOLD */
  .content {
    margin: 0 auto;
    padding: 2rem 1rem;
    max-width: 1200px;
    width: 100%;
  }
  .content h2 {
    text-align: center;
    margin-bottom: 1.5rem;
  }

  /* Tabell + absolutt søk */
  .content .table-wrapper {
    position: relative;
    width: 100%;
    margin: 0.5rem auto 5rem;
    overflow-x: auto;
  }
  /* Søkefeltet absolutt øverst til høyre */
  .content .table-wrapper .search-form {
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
    margin: 0;
    z-index: 10;
  }
  .content .table-wrapper .search-form .form-control {
    flex: 1;
    width: 40%;
    max-width: none !important;
    border-radius: 4px;
    background: white;
  }
  .content .table-wrapper .search-form button,
  .content .table-wrapper .search-form .btn {
    margin-top: 0;
  }
  /* Flytt tabellen ned så den ikke skjules av søkefeltet */
  .content .table-wrapper table {
    margin-top: 60px;
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
  }
  .content .table-wrapper th {
    background-color: #1abc9c;
    color: white;
    text-align: left;
    padding: 12px 15px;
    font-size: 16px;
    font-weight: bold;
  }
  .content .table-wrapper td {
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
  }
  .content .table-wrapper tr:hover {
    background-color: #f5f5f5;
  }

  /* Input/select */
  input, select {
    padding: 6px;
    margin-top: 4px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
  }

  /* Button group */
  .button-group {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 1rem;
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

  /* Tilbake-knapp */
  .btn-back {
    display: block;
    margin: 2rem auto;
    max-width: 200px;
    text-align: center;
  }

  /* MOBILE */
  @media (max-width: 768px) {
    html, body {
      overflow-x: hidden;
      max-width: 100vw;
    }

    /* Hamburger */
    .sidebar { width:100%; left:-100%; padding-top:100px; }
    .sidebar.active { left:0; }
    .hamburger { top:35px; left:16px; }
    .hamburger.hidden { display:block; }

    /* Content */
    .content {
      padding:10px;
      margin-left:0 !important;
      justify-content:flex-start !important;
      padding-top:50px !important;
    }
    .content h2 {
      margin-top:60px;
      margin-bottom:.5rem !important;
    }

    /* Knappbredde */
    .button-group .btn,
    .btn-back {
      width:auto !important;
      max-width:200px;
      margin:1rem auto !important;
      display:block;
      padding:.75rem 1.25rem !important;
      border-radius:.375rem !important;
    }

    /* Tabellmargin */
    .content .table-wrapper:first-of-type { margin-bottom:1rem; }
    .content .table-wrapper + h2 { margin-top:3rem; }

    /* Scrollbare tabeller */
    .content .table-wrapper {
      overflow-x:auto;
      -webkit-overflow-scrolling:touch;
      margin-bottom:1.5rem;
    }
    .content .table-wrapper table {
      min-width:600px;
    }
    .content .table-wrapper th,
    .content .table-wrapper td {
      white-space: nowrap;
      min-width:120px;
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

  <!-- TABELL 1: Trenere -->
  <h2>Trenere per Treningsgruppe</h2>
  <div class="table-wrapper">

    <!-- SØKEFELT (absolutt plassert) -->
    <form method="get" class="search-form d-flex justify-content-end">
      <input
        type="text"
        name="search"
        value="<?= htmlspecialchars($search) ?>"
        placeholder="Søk etter Gruppe ID"
        class="form-control form-control-sm"
      >
      <button type="submit" class="btn btn-sm btn-primary ms-2">Søk</button>
      <?php if ($search !== ''): ?>
        <a href="manage_treningsgrupper_oversikt.php" class="btn btn-sm btn-secondary ms-1">Vis alle</a>
      <?php endif; ?>
    </form>

    <table>
      <thead>
        <tr>
          <th>Gruppe ID</th>
          <th>Kull (Gruppenavn)</th>
          <th>Trenernavn</th>
          <th>Trener Telefon</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $stmt_trenere->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
          <td><?= $row['gruppe_id'] ?></td>
          <td><?= htmlspecialchars($row['kull']) ?></td>
          <td><?= htmlspecialchars($row['navn']) ?></td>
          <td><?= htmlspecialchars($row['telefon']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- TABELL 2: Medlemmer -->
  <h2>Medlemmer per Treningsgruppe</h2>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Gruppe ID</th>
          <th>Kull (Gruppenavn)</th>
          <th>Medlemsnavn</th>
          <th>Medlem Telefon</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $stmt_medlemmer->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
          <td><?= $row['gruppe_id'] ?></td>
          <td><?= htmlspecialchars($row['kull']) ?></td>
          <td><?= htmlspecialchars($row['navn']) ?></td>
          <td><?= htmlspecialchars($row['telefon']) ?></td>
          <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Tilbake-knapp -->
  <div class="button-group">
    <a href="start_side.php" class="btn btn-primary">Tilbake til forsiden</a>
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