<!-- Fil: Backend/Medlem/member_soknad.php -->
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Send inn søknad om medlemskap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <style>
    * {
        box-sizing: border-box;

    }

    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
        color: #333;
    }

    header {
        background-color: #0056b3;
        color: white;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .logo {
        display: flex;
        align-items: center;
    }

    .logo img {
        height: 50px;
        margin-right: 10px;
    }

    .logo span {
        font-size: 1.5rem;
        font-weight: bold;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    nav ul li a:hover {
        color: #ffcc00;
    }

    .menu-toggle {
        display: none;
        flex-direction: column;
        cursor: pointer;
    }

    .menu-toggle span {
        background: white;
        height: 3px;
        width: 25px;
        margin: 4px 0;
        border-radius: 2px;
    }

    nav.active ul {
        display: flex;
        flex-direction: column;
        position: absolute;
        top: 70px;
        left: 0;
        right: 0;
        background-color: #0056b3;
        padding: 20px 0;
    }

    @media (max-width: 768px) {
        nav ul {
            display: none;
        }

        .menu-toggle {
            display: flex;
        }
    }

    .hero {
        text-align: center;
        padding: 50px 20px;
        background: linear-gradient(to bottom right, #d9eaff, #ffffff);
    }

    .hero h1 {
        padding-bottom: 20px;
        margin: 0;
        font-size: 2.5rem;
        color: #0056b3;
    }

    .hero p {
        color: #0056b3;
        margin: 20px 0;
        font-size: 1.2rem;
    }

    .content {
        width: 100%;
        min-height: calc(100vh - 200px);
        /* 🔥 Viktig: Tar høyde for header + footer */
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 40px 20px;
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
        background-color: #0056b3;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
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

    footer {
        background-color: #0056b3;
        color: white;
        padding: 30px 20px;
        text-align: center;
    }


    .footer-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        max-width: 1000px;
        margin: auto;
    }

    .footer-section {
        flex: 1;
        min-width: 250px;
        padding: 10px;
    }

    .footer-section h3 {
        border-bottom: 2px solid white;
        display: inline-block;
        padding-bottom: 5px;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section ul li {
        margin: 8px 0;
    }

    .footer-section ul li a {
        color: white;
        text-decoration: none;
    }

    .footer-section footer {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .footer-section input,
    .footer-section button {
        padding: 10px;
        border-radius: 5px;
    }

    .footer-section button {
        background-color: #ffcc00;
        color: #0056b3;
        border: none;
        cursor: pointer;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }

    .social-icons a {
        color: white;
        text-decoration: none;
        font-size: 1.2rem;
    }

    .footer-bottom {
        margin-top: 20px;
    }

    .form-buttons {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 20px;
    }

    .form-buttons button,
    .form-buttons .btn-tilbake {
        flex: 1;
        text-align: center;
        padding: 10px 15px;
        border: none;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }



    nav ul li a {
        transition: all 0.3s ease;
    }


    nav ul li a:hover {
        background-color: rgba(255, 255, 255, 0.1);
        padding: 8px 12px;
        border-radius: 5px;
    }





    .footer-section ul li a:hover {
        text-decoration: underline;
        color: #ffcc00;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        color: #ffcc00;
        transform: scale(1.2);
        transition: all 0.3s ease;
    }




    .footer-section button:hover {
        background-color: #e6b800;
        transition: all 0.3s ease;
    }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <img src="../../Frontend/Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav id="navbar">
            <ul>
                <li><a href="../../index.php">Hjem</a></li>
                <li><a href="../../Frontend/om_oss.php">Om oss</a></li>
                <li><a href="../login.php">Logg inn</a></li>
                <li><a href="../../Frontend/nyheter.php">Nyheter</a></li>
                <li><a href="../../Frontend/trenere.php">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <div class="hero">
        <h1> Bli Medlem</h1>
        <div class="content">

            <form id="medlemForm" action="process_soknad.php" method="POST">
                <h2>Søknad om medlemskap</h2>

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
                <input type="tel" name="telefon" pattern="[49][0-9]{7}" title="8 sifre som starter med 4 eller 9"
                    required>

                <label for="passord">Passord:</label>
                <input type="password" name="passord" id="passord"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}"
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
                    <label for="gdprCheckbox">Jeg godtar at mine personopplysninger lagres og behandles i henhold til
                        personvernerklæringen</a>.</label>
                    <div id="checkboxError" style="color: red; display: none;">Du må godta personvernerklæringen for å
                        sende inn søknaden.</div>
                </div>

                <div class="text-center mt-4 d-flex justify-content-center gap-3">
                    <button type="submit" name="action" value="add" class="btn btn-primary">
                        Send søknad
                    </button>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='bekreftelse.php'">
                        Tilbake
                    </button>
                </div>
            </form>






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
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Kontakt Oss</h3>
                <p> E-post: ringerike.friidrett@gmail.no</p>
                <p> Telefon: 93073654</p>
                <p> Adresse: Friidrettsstadion, Ringeriksgata 13, Hønefoss</p>
            </div>
            <div class="footer-section">
                <h3>Nyttige Lenker</h3>
                <ul>
                    <li><a href="../../index.php">Hjem</a></li>
                    <li><a href="member_soknad.php">Bli Medlem</a></li>
                    <li><a href="../../Frontend/nyheter.php">Nyheter</a></li>
                    <li><a href="../../Frontend/trenere.php">Trenere</a></li>
                    <li><a href="../../Frontend/personvernerklæring.php">Personvern</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Meld deg på Nyhetsbrev</h3>
                <p>Hold deg oppdatert med våre siste nyheter og arrangementer!</p>
                <form action="#" method="post" class="footer">

                    <input type="email" placeholder="Skriv inn e-post" required id="medlem_box" />
                    <button type="submit">Abonner</button>
                </form>
            </div>
        </div>
</body>

</html>