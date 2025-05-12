<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <style>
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

    .sidebar {
        height: 100vh;
        width: 250px;
        position: fixed;
        background-color: #2c3e50;
        color: white;
        padding: 20px;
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

    .content {
        margin-left: 270px;
        width: calc(100% - 270px);
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        flex-direction: column;
        text-align: center;
    }

    form {
        max-width: 600px;
        min-width: 600px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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

    .error {
        color: red;
        font-size: 0.9em;
        margin-top: 4px;
        text-align: left;
    }

    @media (max-width: 768px) {
        .sidebar {
            display: none;
        }

        .content {
            margin-left: 0;
            width: 100%;
            padding: 10px;
        }

        form {
            width: 100%;
        }
    }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4>Adminpanel</h4>
        <a href="add_members.php"><i class="fas fa-user-plus me-2"></i>Legg til Medlem</a>
        <a href="add_arrangement.php"><i class="fas fa-user-shield me-2"></i>Legg til arrangementer</a>
        <a href="add_friidrett_result.php"><i class="fas fa-running me-2"></i>Legg til friidrett Resultat</a>
        <a href="add_bootcamp_result.php"><i class="fas fa-dumbbell me-2"></i>Legg til Bootcamp Resultat</a>
        <a href="add_payment.php"><i class="fas fa-credit-card me-2"></i>Legg til Betaling</a>
        <a href="add_trener.php"><i class="fas fa-user-tie me-2"></i>Legg til Trener</a>
        <a href="Nyheter/add_nyheter.php"><i class="fas fa-newspaper me-2"></i>Legg til Nyhet</a>
        <a href="add_admin.php"><i class="fas fa-user-shield me-2"></i>Legg til Admin</a>
        <a href="start_side.php"><i class="fas fa-user-shield me-2"></i>Tilbake til Panel</a>
        <a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a>
    </div>

    <div class="content">
        <h2>Legg til nytt medlem</h2>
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