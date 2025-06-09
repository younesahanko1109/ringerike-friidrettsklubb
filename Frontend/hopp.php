<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <title>Løping - Ringerike FIK</title>
			    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="icon" type="image/png" href="Bilder/logo.png" />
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

    .content-wrapper {
        max-width: 900px;
        margin: 40px auto;
        padding: 40px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
        line-height: 1.8;
        font-size: 1.05rem;
        color: #1a1a1a;
        text-align: left;
    }

    .content-section {
        margin-top: 20px;        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: left;
    }

    .content-section img {
        width: 100%;
        max-width: 600px;
        border-radius: 10px;
        margin-top: 15px;
    }

    .content-section h2 {
        color: #0056b3;
        font-size: 1.8rem;
        margin-bottom: 10px;
    }


    .content-wrapper h1,
    .content-wrapper h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-top: 40px;
        margin-bottom: 10px;
        color: #1a1a1a;
    }

    .content-wrapper h2:first-of-type {
        margin-top: 0;
    }

    .content-wrapper ul {
        padding-left: 20px;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .content-wrapper li {
        margin-bottom: 6px;
    }

    .bilde {
        position: relative;
        width: 100%;
        height: 500px;
        overflow: hidden;
        padding: 20px;
    }

    .bilde img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .bilde h1 {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        background-color: rgba(0, 0, 0, 0.5);
        padding: 15px 25px;
        border-radius: 10px;
        font-size: 2rem;
        z-index: 1;
        margin: 0;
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

    .footer-section form {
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
            <img src="Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav id="navbar">
            <ul>
                <li><a href="../index.php">Hjem</a></li>
                <li><a href="om_oss.php">Om oss</a></li>
                <li><a href="../Backend/login.php">Logg inn</a></li>
                <li><a href="nyheter.php">Nyheter</a></li>
                <li><a href="trenere.php">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <div class="hero">
        <h1>Hopp</h1>

        <div class="content-wrapper">
            <section class="content-section">
                <p>Hopp er en spennende og mangfoldig del av friidretten og inkluderer øvelser som lengdehopp,
                    høydehopp, tresteg og stavsprang. Hoppøvelsene utfordrer både spenst, teknikk, styrke og
                    koordinasjon.</p>
                <p>I Ringerike Friidrettsklubb legger vi vekt på å skape et trygt og inkluderende miljø der barn, unge
                    og voksne kan utvikle seg i sitt eget tempo og mestre nye ferdigheter innen de ulike
                    hoppdisiplinene.</p>
                <img src="Bilder/Hopp.jpg" alt="Utøver i hoppøvelse">
            </section>

            <section class="content-section">
                <h2>Vårt Tilbud</h2>
                <p>Vi tilbyr treningstilbud for alle nivåer – fra nybegynnere til erfarne hoppere. Våre trenere gir
                    veiledning i både teknikk, styrke, spenst og skadeforebygging.</p>
                <ul>
                    <li>Lengdehopp, tresteg, høydehopp og stavsprang</li>
                    <li>Tilpassede treningsgrupper etter alder og nivå</li>
                    <li>Deltakelse i lokale og nasjonale konkurranser</li>
                    <li>Individuell oppfølging og teknisk veiledning</li>
                </ul>
                <img src="Bilder/om_oss.jpg" alt="Utøver som hopper">
            </section>

            <section class="content-section">
                <h2>Hvorfor velge oss?</h2>
                <p>Ringerike Friidrettsklubb har et sterkt fagmiljø innen hoppøvelser og tilbyr et inspirerende
                    treningsmiljø. Vi ønsker å gi barn og ungdom en meningsfull fritid og utvikle ferdigheter som
                    spenst, teknikk og selvtillit.</p>
                <p>Med moderne fasiliteter og kompetente trenere legger vi til rette for at alle utøvere skal kunne nå
                    sitt potensial – uansett om målet er å konkurrere eller å ha det gøy med friidrett.</p>
            </section>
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
                    <li><a href="../index.php">Hjem</a></li>
                    <li>
                        <a href="../Backend/Medlem/member_soknad.php">Bli Medlem</a>
                    </li>
                    <li><a href="nyheter.php">Nyheter</a></li>
                    <li><a href="trenere.php">Trenere</a></li>
                    <li><a href="personvernerklæring.php">Personvern</a></li>
					<li><a href="https://deltager.no/Landslagetsfriidrettsskole/arrangement/">Landslagets friidrettsskole</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Meld deg på Nyhetsbrev</h3>
                <p>Hold deg oppdatert med våre siste nyheter og arrangementer!</p>
                <form action="#" method="post">
                    <input type="email" placeholder="Skriv inn e-post" required />
                    <button type="submit">Abonner</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="social-icons">
<a href="https://www.facebook.com/friidrettsskolenRingerike/?locale=nb_NO" target="_blank">Facebook</a>

            </div>
            <p>
                &copy; 2025 Ringerike Friidrettsklubb. Alle rettigheter reservert.
            </p>
        </div>
    </footer>

    <script>
    function toggleMenu() {
        const nav = document.getElementById("navbar");
        nav.classList.toggle("active");
    }
    </script>
</body>

</html>