<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
				    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Om oss - Ringerike Friidrettsklubb</title>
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

    h1,
    h2 {
        color: #2c3e50;
    }

    p {
        margin-bottom: 15px;
        line-height: 1.6;
    }

    ul {
        margin-left: 20px;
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

    .content-wrapper h1,
    .content-wrapper h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-top: 0px;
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
        <h1>Om oss</h1>
        <p><strong>Sist oppdatert:</strong> 20. april 2025</p>

        <div class="content-wrapper">
           <p>Ringerike Friidrettsklubb ble stiftet i 1963 og har gjennom mer enn 60 år vokst til å bli en inkluderende
    klubb med ca. 120 medlemmer i alle aldre.</p>
<p>Vi holder til i vakre omgivelser ved Schjongslunden, med godt utstyrte treningsfasiliteter på Hønefoss
    Stadion og tilgang til bane og lett terreng.</p>
<p>Hos oss finner både mosjonister og konkurranseutøvere en varm velkomst og et faglig sterkt miljø.</p>

<h2>Vår visjon og verdier</h2>
<ul>
    <li><strong>Fellesskap:</strong> Gjennom samarbeid og godt kameratskap løfter vi hverandre.</li>
    <li><strong>Utvikling:</strong> Vi tilrettelegger for målrettet trening med kompetente trenere, slik at alle
        opplever mestring og framgang.</li>
    <li><strong>Glede:</strong> Friidrett skal være morsomt! Vi legger vekt på varierte økter, felles aktiviteter
        og sosiale samlinger.</li>
</ul>

<h2>Treningstilbud</h2>
<ul>
    <li><strong>Rekrutter (6–11 år):</strong> Lekbasert friidrettstrening med fokus på motorikk, koordinasjon og
        grunnleggende øvelser innen sprint, lengde, høyde, kule og diskos.</li>
    <li><strong>Breddegruppa (12+ år):</strong> Allsidig gruppe- og individuell trening med både teknikkøkter og
        kondisjonstrening. Deltakerne får prøve seg i øvelser som sprint, lengde, høyde, kule og diskos.</li>
    <li><strong>Konkurransegrupper:</strong> Spesialiserte grupper for sprintere, mellom- og langdistanseløpere,
        hoppere og kastere. Trenerne er utdannet og følger opp hver enkelt utøver med treningsprogram,
        teknikkveiledning og konkurranseplan.</li>
    <li><strong>Elite U18:</strong> Et tilbud for svært dedikerte ungdomsutøvere under 18 år som ønsker å satse på friidrett på høyt nivå. Treningen er målrettet, individuelt tilpasset og følger utviklingstrappen til Norges Friidrettsforbund. Utøverne får tett oppfølging av erfarne trenere og deltar i nasjonale konkurranser.</li>
    <li><strong>Toppidrett:</strong> For utøvere på nasjonalt og internasjonalt nivå. Toppidrettsgruppen følger helhetlige treningsplaner inkludert fysisk trening, teknikk, restitusjon og mental styrke. Gruppen samarbeider med Olympiatoppen og andre prestasjonsmiljøer for best mulig utvikling.</li>
</ul>

<h2>Aktiviteter og arrangementer</h2>
<ul>
    <li><strong>Klubbstevner & interne konkurranser:</strong> Vi arrangerer 2 stevner årlig på eget anlegg.</li>
    <li><strong>Landslagets Friidrettsskole:</strong> Sommerskole for barn 6–13 år hver sommer.</li>
    <li><strong>Tinestafetten:</strong> Lyst til å konkurrere i stafett sammen med skolelaget? Dette løpet drar med alle skolene rundt Hole, Ringerike og Jevnaker hver mai.</li>
    <li><strong>Ringerike 3km:</strong> Test din tid på 3000m på bane? Et opplegg som samler løpere fra hele regionen.</li>
    <li><strong>Sosiale treff:</strong> Grillkvelder og andre aktiviteter gir rom for samhold utover treningstid.</li>
</ul>

<h2>Bli medlem</h2>
<p>Medlemskap koster kr 250 for støttemedlemmer. Aktivitetsavgift varierer alder. Familierabatt tilbys. Du melder deg enkelt inn via min idrett.</p>

<h2>Kontakt oss</h2>
<ul>
    <li><strong>E-post:</strong> <a href="mailto:ringrike.friidrett@gmail.com">ringrike.friidrett@gmail.com</a></li>
    <li><strong>Telefon:</strong> 93073654</li>
    <li><strong>Adresse:</strong> Friidrettsstadion, Ringeriksgata 13, Hønefoss</li>
    <li><strong>Følg oss på Facebook og Instagram:</strong> @RingerikeFriidrett</li>
</ul>
<p>Velkommen til <strong>Ringerike Friidrettsklubb</strong> – sammen skaper vi løpeglede og idrettsopplevelser for livet!</p>





        </div>

    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Kontakt Oss</h3>
                <p> E-post: ringerike.friidrett@gmail.com</p>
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
