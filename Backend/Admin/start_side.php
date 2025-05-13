<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /Backend/login.php");
    exit();
}

require_once __DIR__ . '/../supabase_connect.php';

$foresporselMottatt = false;
$avsluttetMedlem = false;

try {
    // Ventende
    $stmt = $pdo->query("SELECT COUNT(*) FROM medlemmer WHERE status = 'ventende'");
    $antall = $stmt->fetchColumn();
    if ($antall > 0) {
        $foresporselMottatt = true;
    }

    // Avsluttet
    $stmt = $pdo->query("SELECT COUNT(*) FROM medlemmer WHERE status = 'uaktiv'");
    $avsluttetAntall = $stmt->fetchColumn();
    if ($avsluttetAntall > 0) {
        $avsluttetMedlem = true;
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Feil ved henting av medlemsdata: " . htmlspecialchars($e->getMessage()) . "</div>";
}

?>



<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Sørg for å inkludere dette i <head> eller nederst i <body> -->
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
    }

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
    }

    .sidebar.active {
        left: 0;
    }

    .sidebar h4 {
        margin-bottom: 20px;
        font-weight: bold;
    }

    .sidebar a,
    .accordion-button {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 0;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .accordion-button:hover {
        color: #1abc9c;
        text-decoration: underline;
    }

    .accordion-button:focus {
        box-shadow: none !important;
    }

.hamburger {
    position: absolute; /* Endret fra fixed */
    top: 20px;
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

    .content {
        transition: margin-left 0.3s ease;
        padding: 30px;
        padding-top: 60px;
       
        margin-left: 0;
    }


    .sidebar.active~.content {
        margin-left: 270px;
    }

.dashboard-header {
    display: flex;
    justify-content: center; /* Midtstill overskriften */
    align-items: center;
    margin-bottom: 20px;
    padding-top: 20px;
}




    .dashboard-header h2 {
        font-weight: bold;
    }

    .card-tile {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        text-align: center;
        transition: 0.3s;
        height: 100%;
    }

    .card-tile:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-3px);
    }

    .card-tile i {
        font-size: 30px;
        color: #1abc9c;
        margin-bottom: 10px;
    }

    .logout-link {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        background-color: #c0392b;
        color: white;
        text-align: center;
        padding: 10px 15px;
        border-radius: 5px;
        font-weight: bold;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .logout-link:hover {
        background-color: #e74c3c;
        text-decoration: none;
        color: white;
    }

    button {
        margin-top: 20px;
        padding: 12px 20px;
        border: none;
        background-color: #1abc9c;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #17a589;
    }

    /*ipad*/

    @media (max-width: 1024px) {
        form {
            max-width: 80%;
        }

        .sidebar.active+.content form {
            margin-left: 260px;
            max-width: calc(100% - 280px);
            /* ekstra luft */
        }
    }

 @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            left: -100%;
            padding-top: 100px;
        }

        .sidebar.active {
            left: 0;
        }

        .hamburger.hidden {
            display: block;
        }

        .content {
            padding: 10px;
            margin-left: 0 !important;
        }

        form {
            width: 100%;
            max-width: 80%;
            padding: 20px;
        }
				  .content {
    /* bytt ut justify-content: center slik at innholdet ikke lenger er vertikalt sentrert */
    justify-content: flex-start !important;
    /* gi mer topp-padding for å skyve alt ned */
    padding-top: 50px !important;
  }

        /* 👇 Legg til her */
        .content h2 {
            margin-top: 60px;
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

        <!-- Logg ut -->
        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="dashboard-header">
            <h2>Velkommen til Admin-panelet</h2>
        </div>
<div class="d-flex flex-wrap gap-3 justify-content-center mb-4">
    <?php if ($foresporselMottatt): ?>
    <div class="alert alert-warning m-0">
        <strong>Varsel:</strong>
        Et medlemsforespørsel har blitt mottatt.
    </div>
    <?php endif; ?>

    <?php if ($avsluttetMedlem): ?>
    <div class="alert alert-danger m-0">
        <strong>Varsel:</strong>
        Et medlem har avsluttet sitt medlemskap.
    </div>
    <?php endif; ?>
</div>


        <div class="row g-4">
            <div class="col-md-4">
                <a href="add_members.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-plus"></i>
                        <h5>Legg til Medlem</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_medlem_soknad.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-calendar-check"></i>
                        <h5>Se forespørsler for Medlemskap</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_arrangement.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Legg til Arrangementer</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_member_arrangement.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Administrer Medlemmer i Arrangementer</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_friidrett_result.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Legg til Friidrett Resultat</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_bootcamp_result.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-dumbbell"></i>
                        <h5>Legg til Bootcamp Resultat</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_payment.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-credit-card"></i>
                        <h5>Legg til Betaling</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_trener.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-tie"></i>
                        <h5>Legg til Trener</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_treningsgrupper_oversikt.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-tie"></i>
                        <h5>Se Alle Grupper og Deltakere</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="add_admin.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-shield"></i>
                        <h5>Legg til Admin</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="add_treningsgruppe.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-shield"></i>
                        <h5>Legg til Treningsgruppe</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="Nyheter/add_nyheter.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-newspaper"></i>
                        <h5>Legg til Nyhet</h5>
                    </div>
                </a>
            </div>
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