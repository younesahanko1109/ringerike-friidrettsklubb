<?php
session_start();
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

  .sidebar.active {
      left: 0;
  }

  .sidebar h4 {
      margin-bottom: 20px;
      font-weight: bold;
  }

  .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px 0;
      transition: color 0.3s;
  }

  .sidebar a:hover {
      color: #1abc9c;
      text-decoration: underline;
  }

  .accordion-button:focus {
      box-shadow: none;
      outline: none;
  }

  /* HAMBURGER MENU BUTTON */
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

  .hamburger.hidden {
      display: none;
  }

  /* Push content over when sidebar is open */
  .sidebar.active ~ .content {
      margin-left: 260px;
  }

  table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      overflow: hidden;
      margin-top: 20px;
  }

  th {
      background-color: #1abc9c;
      color: white;
      text-align: left;
      padding: 12px 15px;
      font-size: 16px;
      font-weight: bold;
  }

  td {
      padding: 10px 15px;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
  }

  tr:hover {
      background-color: #f5f5f5;
  }

  input,
  select {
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

  form {
      max-width: 600px;
      min-width: 600px;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  form label {
      font-weight: bold;
      margin-top: 10px;
      display: block;
      text-align: left;
  }

  form input,
  form select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
  }

.button-group {
  display: flex;
  justify-content: center;   /* sentrerer knappen */
  gap: 1rem;                 /* om du legger til flere knapper */
  margin-top: 1rem;          /* litt luft over */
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


/* --- Innholdscontainer --- */
.content {
  /* Fjern margin-left:260px */
  margin: 0 auto;       
  /* Gi litt luft rundt toppen/bunn og sider */
  padding: 2rem 1rem;
  /* Begrens maksimal bredde for sentrering */
  max-width: 1200px;
  /* La bredden være 100% av max-width */
  width: 100%;
}

/* --- Table-wrapper --- */
.content .table-wrapper {
  width: 100%;
  /* mer luft over/below */
  margin: 0.5rem auto 5rem;
  overflow-x: auto;
}


/* --- Tabell fyller wrapperen --- */
.content .table-wrapper table {
  width: 100%;
}

/* --- Sentrer overskrift --- */
.content h2 {
  text-align: center;
  margin-bottom: 1.5rem; /* luft under tittelen */
}

/* --- Sentrer "Tilbake"-knappen --- */
.btn-back {
  display: block;
  margin: 2rem auto;    /* 2rem over/bunn, horisontalt auto for sentrering */
  max-width: 200px;     /* valgfritt: begrens knappens bredde */
  text-align: center;  
}

/* Mobil */
@media (max-width: 768px) {
  html, body {
    overflow-x: hidden;
    max-width: 100vw;
  }

  /* Flytende knappbredde */
  .button-group .btn,
  .btn-back {
    width: auto !important;      /* fjern 100%-tvang */
    max-width: 200px;             /* begrens bredden */
    margin: 1rem auto !important; /* vertikale marger og auto-sentrering */
    display: block;               /* la auto-margin fungere */
    padding: 0.75rem 1.25rem !important; /* litt mer padding */
    border-radius: 0.375rem !important;  /* rundere hjørner */
  }

  /* === SIDEBAR & HAMBURGER === */
  .sidebar {
    width: 100%;
    left: -100%;
    padding-top: 100px;
  }

  .sidebar.active {
    left: 0;
  }

  .hamburger {
    top: 35px;
    left: 16px;
  }

  .hamburger.hidden {
    display: block;
  }

  /* === INNHOLD === */
  .content {
    padding: 10px;
    margin-left: 0 !important;
    justify-content: flex-start !important;
    padding-top: 50px !important;
  }

  .content h2 {
    margin-top: 60px;
    margin-bottom: 0.5rem !important;
  }

  /* === SØKEFELT UNDER TITTEL === */
  .table-wrapper {
    padding-top: 0.5rem;
    overflow-x: auto;
    margin-bottom: 1.5rem;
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
    margin-top: 12px;
    white-space: nowrap;
  }

  .content .btn {
    width: 100%;
    margin-bottom: 10px;
  }

  /* Pagination mindre */
  .pagination .page-item .page-link {
    width: 2rem;
    height: 2rem;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    font-size: 0.9rem;
  }

  .pagination .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
  }

  /* Avstand mellom tabell og neste overskrift */
  .content .table-wrapper:first-of-type {
    margin-bottom: 1rem;
  }
  .content .table-wrapper + h2 {
    margin-top: 3rem;
  }

  /* Scrollbare tabeller */
  .table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .table-wrapper table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
  }

  .table-wrapper th,
  .table-wrapper td {
    white-space: nowrap;
    min-width: 120px;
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
                        <a href="add_members.php" class="d-block text-white mb-1">Legg til medlem</a>
                        <a href="add_payment.php" class="d-block text-white mb-1">Legg til betaling</a>
                        <a href="manage_members.php" class="d-block text-white mb-1">Administrer medlemmer</a>
                        <a href="manage_medlem_soknad.php" class="d-block text-white mb-1">Medlemsforespørsler</a>
                        <a href="manage_payments.php" class="d-block text-white">Administrer betalinger</a>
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
                        <a href="add_arrangement.php" class="d-block text-white mb-1">Legg til arrangement</a>
                        <a href="add_bootcamp_result.php" class="d-block text-white mb-1">Legg til Bootcamp-resultat</a>
                        <a href="add_friidrett_result.php" class="d-block text-white mb-1">Legg til
                            friidrettsresultat</a>
                        <a href="add_member_arrangement.php" class="d-block text-white mb-1">Legg til medlem i
                            arrangement</a>
                        <a href="manage_arrangement.php" class="d-block text-white mb-1">Administrer arrangement</a>
                        <a href="manage_bootcamp_result.php" class="d-block text-white mb-1">Administrer
                            Bootcamp-resultat</a>
                        <a href="manage_friidrett_result.php" class="d-block text-white mb-1">Administrer
                            friidrettsresultat</a>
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
                        <a href="add_trener.php" class="d-block text-white mb-1">Legg til trener</a>
                        <a href="add_treningsgruppe.php" class="d-block text-white mb-1">Legg til treningsgruppe</a>
                        <a href="manage_trenere.php" class="d-block text-white mb-1">Administrer trenere</a>
                        <a href="manage_treningsgrupper_oversikt.php"
                            class="d-block text-white mb-1">Treningsgruppeoversikt</a>
                        <a href="manage_treningsgrupper.php" class="d-block text-white">Administrer treningsgrupper</a>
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
                        <a href="add_admin.php" class="d-block text-white mb-1">Legg til admin</a>
                        <a href="Nyheter/add_nyheter.php" class="d-block text-white mb-1">Legg til nyhet</a>
                        <a href="manage_admin.php" class="d-block text-white mb-1">Administrer admin</a>
                        <a href="Nyheter/manage_nyheter.php" class="d-block text-white">Administrer nyheter</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

    <div class="content">
        <h2>Trenere per Treningsgruppe</h2>
		<div class="table-wrapper">



        <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . (htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>
        <table border="1">
            <tr>
                <th>Gruppe ID</th>
                <th>Gruppenavn (kull)</th>
                <th>Trenernavn</th>
                <th>Trener Telefon</th>
            </tr>

            <?php
        require __DIR__ . '/../supabase_connect.php';

        // Trenere i grupper
        $sql_trenere = "
            SELECT tg.gruppe_id, g.kull, t.navn, t.telefon
            FROM Trener_Gruppe tg
            JOIN Trenere t ON tg.trener_id = t.trener_id
            JOIN Treningsgrupper g ON tg.gruppe_id = g.gruppe_id
            ORDER BY tg.gruppe_id, t.navn
        ";
        $stmt_trenere = $pdo->query($sql_trenere);
        while ($row = $stmt_trenere->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['gruppe_id']}</td>
                <td>{$row['kull']}</td>
                <td>{$row['navn']}</td>
                <td>{$row['telefon']}</td>
            </tr>";
        }
        ?>
        </table>
		    </div>


        <h2>Medlemmer per Treningsgruppe</h2>
				<div class="table-wrapper">

        <table border="1">
            <tr>
                <th>Gruppe ID</th>
                <th>Gruppenavn (kull)</th>
                <th>Medlemsnavn</th>
                <th>Medlem Telefon</th>
                <th>Status</th>
            </tr>

            <?php
        // Medlemmer i grupper
        $sql_medlemmer = "
            SELECT m.gruppe_id, g.kull, m.navn, m.telefon, m.status
            FROM Medlemmer m
            JOIN Treningsgrupper g ON m.gruppe_id = g.gruppe_id
            ORDER BY m.gruppe_id, m.navn
        ";
        $stmt_medlemmer = $pdo->query($sql_medlemmer);
        while ($row = $stmt_medlemmer->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['gruppe_id']}</td>
                <td>{$row['kull']}</td>
                <td>{$row['navn']}</td>
                <td>{$row['telefon']}</td>
                <td>{$row['status']}</td>
            </tr>";
        }
        ?>
        </table>
		    </div>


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