<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Ringerike Friidrettsklubb </title>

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
</style>
</head>

<body>

    <header>
        <div class="logo">
            <img src="Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Hjem</a></li>
                <li><a href="Backend/bruker_login.php">Logg inn</a></li>
                <li><a href="nyheter.php">Nyheter</a></li>
                <li><a href="Trenere.html">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Velkommen!</h2>
        <p>Dette er hjemmesiden til Ringerike Friidrettsklubb.</p>
    </main>

</body>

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
                <input type="email" placeholder="Skriv inn e-post" required>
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
        <p>&copy; 2024 Ringerike Friidrettsklubb. Alle rettigheter reservert.</p>
    </div>
</footer>

</html>