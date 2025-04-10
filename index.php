<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ringerike Friidrettsklubb</title>
</head>

<style>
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
}

header .logo {
    display: flex;
    align-items: center;
}

header .logo img {
    height: 50px;
    margin-right: 10px;
}

header .logo span {
    font-size: 1.5rem;
    font-weight: bold;
}

nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 20px;
}

nav ul li {
    padding: 10px 15px;
    border: 2px solid transparent;
    transition: all 0.3s;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

nav ul li:hover {
    border: 2px solid white;
    border-radius: 5px;
}

.hero {
    text-align: center;
    padding: 50px 20px;
    background: linear-gradient(to bottom right, #d9eaff, #ffffff);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    color: white;
}

/* Sørg for at tekstene i hero er hvite */
.hero h1 {
    margin: 0;
    font-size: 3rem;
    color: #0056b3;
}

.hero p {
    color: #0056b3;
    margin: 20px 0;
    font-size: 1.2rem;
}

p.tilbud_hos_oss {
    margin-top: 80px;
    font-size: 2rem;
}

/* Knappene i hero */
.buttons a {
    padding: 15px 25px;
    background-color: #0056b3;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    transition: transform 0.3s, background-color 0.3s;
    font-weight: bold;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

.buttons a:hover {
    background-color: #003d80;
    transform: scale(1.05);
}

/* Trenerseksjonen */
.trainer-section {
    max-width: 1200px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 50px;
    padding-top: 30px;
}

/* Kortene */
/* Starttilstand: Skjult med opacity 0 og litt nede */
.trainer-card img {
    width: 250px;
    height: 250px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
    opacity: 0;
    transform: translateY(30px) scale(0.8);
    /* Starter litt nede og mindre */
    animation: popUp 1s ease-out forwards;
}

/* Forskjellig delay for hvert bilde slik at de popper opp én etter én */
.trainer-card:nth-child(1) img {
    animation-delay: 0.5s;
}

.trainer-card:nth-child(2) img {
    animation-delay: 1s;
}

.trainer-card:nth-child(3) img {
    animation-delay: 1.5s;
}

/* Pop-up animasjon */
@keyframes popUp {
    0% {
        opacity: 0;
        transform: translateY(30px) scale(0.8);
    }

    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Profilbildene i trenerkortene */
.trainer-card img {
    width: 250px;
    height: 250px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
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
    padding-bottom: 20px;
}

.footer-section {
    flex: 1;
    min-width: 250px;
    padding: 10px;
}

.footer-section h3 {
    font-size: 1.2rem;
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
    transition: color 0.3s;
}

.footer-section ul li a:hover {
    color: #ffcc00;
}

.footer-section form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
}

.footer-section input {
    padding: 10px;
    border-radius: 5px;
    border: none;
    outline: none;
}

.footer-section button {
    padding: 10px;
    background-color: #ffcc00;
    border: none;
    color: #0056b3;
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
}

.footer-section button:hover {
    background-color: #ffaa00;
    transform: scale(1.05);
}

.footer-bottom {
    margin-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.3);
    padding-top: 15px;
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 10px;
}

.social-icons a {
    color: white;
    font-size: 1.2rem;
    text-decoration: none;
    transition: transform 0.3s, color 0.3s;
}

.social-icons a:hover {
    transform: scale(1.2);
    color: #ffcc00;
}
</style>

<body>
    <header>
        <div class="logo">
            <img src="Frontend/Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Hjem</a></li>
                <li><a href="Backend/login.php">Logg inn</a></li>
                <li><a href="nyheter.php">Nyheter</a></li>
                <li><a href="Trenere.html">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <div class="hero">
        <h1>Velkommen til Ringerike Friidrettsklubb</h1>
        <p>Opplev gleden ved friidrett! Bli med i dag.</p>
        <div class="buttons">
            <a href="Backend/Medlem/member_soknad.php">Bli medlem</a>
            <a href="Backend/bruker_login.php">Logg inn</a>
            <a href="#">Arrangement</a>
        </div>

        <p class="tilbud_hos_oss">Tilbud hos oss</p>

        <!-- Trenerseksjon flyttet inn i hero -->
        <section class="trainer-section">
            <div class="trainer-card" onclick="window.location.href='ola.html'">
                <img src="Frontend/Bilder/running.png" alt="Trener 1" />
                <p>Løping</p>
            </div>

            <div class="trainer-card" onclick="window.location.href='oliver.html'">
                <img src="Frontend/Bilder/kule.jpg" alt="Trener 2" />

                <p>Kulestøt</p>
            </div>

            <div class="trainer-card" onclick="window.location.href='valentin.html'">
                <img src="Frontend/Bilder/Stille_lengde.jpg" alt="Trener 3" />

                <p>Hopp</p>
            </div>
        </section>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Kontakt Oss</h3>
                <p>Epost: oliverkjos@gmail.com</p>
                <p>Tlf: +47XXXXXXXX</p>
            </div>

            <div class="footer-section">
                <h3>Nyttige Lenker</h3>
                <ul>
                    <li><a href="index.php">Hjem</a></li>
                    <li><a href="medlem.html">Bli Medlem</a></li>
                    <li><a href="nyheter.html">Nyheter</a></li>
                    <li><a href="Trenere.html">Trenere</a></li>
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
                <a href="#" class="facebook">Facebook</a>
                <a href="#" class="instagram">Instagram</a>
                <a href="#" class="twitter">Twitter</a>
            </div>
            <p>
                &copy; 2024 Ringerike Friidrettsklubb. Alle rettigheter reservert.
            </p>
        </div>
    </footer>
</body>

</html>