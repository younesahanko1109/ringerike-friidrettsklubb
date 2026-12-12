<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Legg til Friidrettsresultat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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
            transition: 0.3s;
        }

        .sidebar a:hover {
            color: #1abc9c;
            text-decoration: underline;
        }

.hamburger {
    position: absolute; /* Ikke fixed! */
    top: 20px;           /* Mellomrom fra toppen */
    left: 20px;          /* Litt inn fra venstre */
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
            margin-left: 0;
			padding-top: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }
		
		

        .sidebar.active ~ .content {
            margin-left: 270px;
        }

        form {
            width: 100%;
            max-width: 700px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        form label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            text-align: left;
        }

        form input,
        form select,
        form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 15px;
            padding: 10px 15px;
            border: none;
            background-color: #1abc9c;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

      button:hover {
        background: #17a589;
    }


        #message {
            display: none;
            background: #f1f1f1;
            color: #000;
            padding: 15px;
            margin-top: 10px;
            border-radius: 5px;
        }

        #message p {
            margin: 0;
            font-size: 0.9em;
        }

        .valid {
            color: green;
        }

        .valid:before {
            content: "✔ ";
        }

        .invalid {
            color: red;
        }

        .invalid:before {
            content: "✖ ";
        }
		    .accordion-button:focus {
        box-shadow: none;
        outline: none;
        /* Fjern blå kant når trykket */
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
                        <a href="manage_member_arrangement.php" class="d-block text-white">Administrer Deltakere</a>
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
        <h2 style="margin-bottom: 35px;">Legg til nytt Friidrett resultat</h2>

        <form action="process_friidrett_result.php" method="POST">
            <input type="hidden" name="action" value="add">

            <label for="medlem_id">Bruker ID:</label>
            <select name="medlem_id" id="medlem_id" required>
                <option value="">Velg medlem ID</option>
                <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT medlem_id, navn, medlemskapstype 
                    FROM Medlemmer 
                    WHERE medlemskapstype IN ('Friidrett', 'Kombinasjon')";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['medlem_id']}' 
                            data-navn='{$row['navn']}' 
                            data-medlemskap='{$row['medlemskapstype']}'>
                            {$row['medlem_id']} - {$row['navn']} ({$row['medlemskapstype']})
                    </option>";
            }
            ?>
            </select>

            <label for="medlemskapstype">Medlemskapstype:</label>
            <input type="text" id="medlemskapstype" name="medlemskapstype" required readonly>

            <label for="navn">Navn:</label>
            <input type="text" id="navn" name="navn" required readonly>

            <label for="dato">Dato:</label>
            <input type="date" name="dato" required>

            <label for="sted">Sted:</label>
            <input type="text" name="sted" required>

            <label for="ovelse">Øvelse:</label>
            <input type="text" name="ovelse" required>

            <label for="distanse">Distanse i M:</label>
            <input type="number" name="distanse">

            <label for="startnummer">Startnummer:</label>
            <input type="number" name="startnummer">

            <label for="resultat">Resultat:</label>
            <input type="text" name="resultat">

            <label for="plassering">Plassering:</label>
            <input type="number" name="plassering">




            <div class="text-center mt-4 d-flex justify-content-center gap-3">
                <button type="submit" name="action" value="add" class="btn btn-primary">
                    Legg til Resultat
                </button>
                <button type="button" class="btn btn-primary"
                    onclick="window.location.href='manage_friidrett_result.php'">
                    Administrer Resultater
                </button>
            </div>
        </form>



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
    document.getElementById('medlem_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var navn = selectedOption.getAttribute('data-navn');
        var medlemskap = selectedOption.getAttribute('data-medlemskap');
        document.getElementById('navn').value = navn ? navn : '';
        document.getElementById('medlemskapstype').value = medlemskap ? medlemskap : '';
    });
    </script>

</body>

</html>