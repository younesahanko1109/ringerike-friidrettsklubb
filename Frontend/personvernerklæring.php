<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
				    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Personvernerklæring - Ringerike Friidrettsklubb</title>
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
      font-size: 2.3rem;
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


  /* === Mobil-justeringer === */
  @media (max-width: 768px) {
    /* Unngå horisontal scroll */
    html, body {
      overflow-x: hidden;
    }
    /* Tett inn mot kantene */
    .hero {
      padding-left: 10px;
      padding-right: 10px;
    }
    .content-wrapper {
      margin: 20px 0;
      padding-left: 10px;
      padding-right: 10px;
    }
    footer {
      padding-left: 10px;
      padding-right: 10px;
    }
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
        <h1>Personvernerklæring</h1>
        <p><strong>Sist oppdatert:</strong> 20. april 2025</p>

        <div class="content-wrapper">
            <h2>1. Hvem vi er</h2>
            <p>
                Ringerike Friidrettsklubb er ansvarlig for behandlingen av
                personopplysninger som samles inn gjennom våre systemer og skjemaer.
            </p>

            <h2>2. Hvilke personopplysninger vi samler inn</h2>
            <p>
                Vi lagrer følgende informasjon om medlemmer, trenere og foresatte:
            </p>
            <ul>
                <li>Navn</li>
                <li>E-postadresse</li>
                <li>Telefonnummer</li>
                <li>Fødselsdato</li>
                <li>Passord (lagret sikkert og kryptert)</li>
                <li>Medlemskapstype og gruppe</li>
                <li>Trenings- og arrangementsdeltakelse</li>
                <li>Betalingsinformasjon (beløp, frist, status, KID, kontonummer)</li>
                <li>Bilder av trenere (frivillig)</li>
                <li>Resultater og prestasjoner i friidrett og bootcamp</li>
            </ul>

            <h2>3. Hvorfor samler vi inn data</h2>
            <p>Vi samler inn data for å kunne:</p>
            <ul>
                <li>Administrere medlemskap og treningsgrupper</li>
                <li>Kommunisere med medlemmer og foresatte</li>
                <li>Planlegge og gjennomføre arrangementer</li>
                <li>Føre oversikt over betalinger</li>
                <li>Lagre resultater og statistikk</li>
            </ul>

            <h2>4. Lagring og sletting</h2>
            <p>
                Vi lagrer data så lenge det er nødvendig for formålet det ble samlet
                inn for, og i tråd med lovpålagte krav. Du kan når som helst be om å
                få slettet dine personopplysninger.
            </p>

            <h2>5. Sikkerhet</h2>
            <p>
                Vi bruker sikre tilkoblinger og tilgangskontroll (Supabase Auth) for å
                beskytte dine data. Passord lagres som kryptografiske hasher og bilder
                lastes opp via sikret lagring.
            </p>

            <h2>6. Dine rettigheter</h2>
            <p>Du har rett til:</p>
            <ul>
                <li>Å be om innsyn i hvilke opplysninger vi har om deg</li>
                <li>Å få rettet feilaktig informasjon</li>
                <li>Å få slettet dine data («retten til å bli glemt»)</li>
                <li>
                    Å klage til Datatilsynet dersom du mener dine rettigheter ikke
                    ivaretas
                </li>
            </ul>

            <h2>7. Kontaktinformasjon</h2>
            <p>
                For spørsmål om personvern, kontakt oss på:<br />
                <strong>E-post:</strong> ringerikefriidrettsklubb@gmail.com
            </p>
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