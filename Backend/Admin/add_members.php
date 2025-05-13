<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem</title>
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
		<a href="start_side.php" class="d-block text-white px-3 mt-3">
    <i class="fas fa-user-shield me-2"></i>Tilbake til Panel
</a>

        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

    <div class="content">
        <h2 style="margin-bottom: 35px;">Legg til nytt Medlem</h2>
        <form id="medlemForm" action="process_members.php" method="POST">
            <label for="medlemskapstype">Medlemskapstype:</label>
            <select name="medlemskapstype" class="form-control" required>
                <option value="">Velg medlemskapstype</option>
                <option value="Friidrett">Friidrett</option>
                <option value="Bootcamp">Bootcamp</option>
                <option value="Kombinasjon">Kombinasjon</option>
            </select>

            <label for="navn">Navn:</label>
            <input type="text" name="navn" pattern="^[A-Za-zÆØÅæøå\s\-]+$"
                title="Navn kan ikke inneholde tall eller spesialtegn" required>



            <label for="epost">E-post:</label>
            <input type="email" name="epost" id="epost" required>
            <div id="epostError" class="error"></div>

            <label for="telefon">Telefon:</label>
            <input type="tel" name="telefon" pattern="[49][0-9]{7}" title="8 sifre som starter med 4 eller 9" required>


            <label for="passord">Passord:</label>
            <input type="password" name="passord" id="passord" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}"
                title="Passordet må ha minst 8 tegn, en stor bokstav, en liten bokstav, et tall og et spesialtegn."
                required>
            <div id="message">
                <p id="letter" class="invalid">Minst én <b>liten bokstav</b></p>
                <p id="capital" class="invalid">Minst én <b>stor bokstav</b></p>
                <p id="number" class="invalid">Minst ett <b>tall</b></p>
                <p id="special" class="invalid">Minst ett <b>spesialtegn</b></p>
                <p id="length" class="invalid"><b>Minst 8 tegn</b></p>
            </div>

            <label for="fodselsdato">Fødselsdato:</label>
            <input type="date" name="fodselsdato" id="fodselsdato" required>
            <div id="fodselsdatoError" class="error"></div>

            <label for="gruppe_id">Treningsgruppe:</label>
            <select name="gruppe_id">
                <option value="">Velg treningsgruppe</option>
                <?php
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['gruppe_id']}'>
                          {$row['gruppe_id']} - {$row['kull']}
                      </option>";
            }
            ?>
            </select>

            <label for="status">Status:</label>
            <select name="status">
                <option value="aktiv">Aktiv</option>
                <option value="ventende">Ventende</option>
                <option value="uaktiv">Uaktiv</option>
            </select>

            <div class="text-center mt-4 d-flex justify-content-center gap-3">
                <button type="submit" name="action" value="add" class="btn btn-primary">
                    Legg til medlem
                </button>
                <button type="button" class="btn btn-primary" onclick="window.location.href='manage_members.php'">
                    Administrer medlemmer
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
            if (!sidebar.contains(event.target) && !hamburger.contains(event.target) && sidebar.classList.contains("active")) {
                sidebar.classList.remove("active");
                hamburger.classList.remove("hidden");
            }
        });
    const password = document.getElementById("passord");
    const message = document.getElementById("message");
    const letter = document.getElementById("letter");
    const capital = document.getElementById("capital");
    const number = document.getElementById("number");
    const special = document.getElementById("special");
    const length = document.getElementById("length");

    password.onfocus = () => {
        message.style.display = "block";
    }

    password.onblur = () => {
        message.style.display = "none";
    }

    password.onkeyup = () => {
        // Lowercase
        const lowerCase = /[a-z]/;
        letter.className = lowerCase.test(password.value) ? "valid" : "invalid";

        // Uppercase
        const upperCase = /[A-Z]/;
        capital.className = upperCase.test(password.value) ? "valid" : "invalid";

        // Numbers
        const numbers = /[0-9]/;
        number.className = numbers.test(password.value) ? "valid" : "invalid";

        // Special characters
        const specialChar = /[\W_]/;
        special.className = specialChar.test(password.value) ? "valid" : "invalid";

        // Length
        length.className = password.value.length >= 8 ? "valid" : "invalid";
    }
    </script>

</body>

</html>