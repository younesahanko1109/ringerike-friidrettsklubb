
<!-- Fil: Backend/Medlem/member_soknad.php -->
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Send inn søknad om medlemskap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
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
        width: 100%;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 20px;
    }

    form {
        width: 100%;
        max-width: 600px;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
    form select {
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
    <div class="content">
        <h2>Søknad om medlemskap</h2>
        <form id="medlemForm" action="process_soknad.php" method="POST">

            <label for="medlemskapstype">Medlemskapstype:</label>
            <select name="medlemskapstype" required>
                <option value="">Velg medlemskapstype</option>
                <option value="Friidrett">Friidrett</option>
                <option value="Bootcamp">Bootcamp</option>
                <option value="Kombinasjon">Kombinasjon</option>
            </select>

            <label for="navn">Navn:</label>
            <input type="text" name="navn" pattern="^[A-Za-zÆØÅæøå\s\-]+$"
                title="Navn kan ikke inneholde tall eller spesialtegn" required>

            <label for="epost">E-post:</label>
            <input type="email" name="epost" required>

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

            <div style="margin-top: 15px;">
                <input type="checkbox" id="gdprCheckbox">
                <label for="gdprCheckbox">Jeg godtar at mine personopplysninger lagres og behandles i henhold til personvernerklæringen</a>.</label>
                <div id="checkboxError" style="color: red; display: none;">Du må godta personvernerklæringen for å sende inn søknaden.</div>
            </div>

            <br><br>
            <button type="submit" name="action" value="add">Send søknad</button>
        </form>

        <br>
        <a href="bekreftelse.php"><button>Tilbake</button></a>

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
            letter.className = /[a-z]/.test(password.value) ? "valid" : "invalid";
            capital.className = /[A-Z]/.test(password.value) ? "valid" : "invalid";
            number.className = /[0-9]/.test(password.value) ? "valid" : "invalid";
            special.className = /[\W_]/.test(password.value) ? "valid" : "invalid";
            length.className = password.value.length >= 8 ? "valid" : "invalid";
        }

        document.getElementById("medlemForm").addEventListener("submit", function(event) {
            const checkbox = document.getElementById("gdprCheckbox");
            const errorMsg = document.getElementById("checkboxError");

            if (!checkbox.checked) {
                event.preventDefault();
                errorMsg.style.display = "block";
                checkbox.focus();
            } else {
                errorMsg.style.display = "none";
            }
        });
        </script>
    </div>
</body>
</html>
