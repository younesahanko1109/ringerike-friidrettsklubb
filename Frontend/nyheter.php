<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ringerike Friidrettsklubb | Nyheter</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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

    nav ul li a:hover {
        color: #ffcc00;
    }

    .hero {
        background: linear-gradient(to right, #dceeff, #ffffff);
        padding: 80px 20px;
        text-align: center;
    }

    .hero h1 {
        font-size: 3rem;
        color: var(--primary);
        color: #0056b3;
    }

    .news-section {
        max-width: 1300px;
        margin: auto;
        padding: 60px 20px;
    }

    .news-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--primary);
        padding-bottom: 10px;
        margin-bottom: 40px;
    }

    .news-header h2 {
        font-size: 2rem;
        color: var(--primary);
        color: #0056b3;
    }

    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
    }

    .card {
        min-height: 400px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 30px rgba(0, 0, 0, 0.1);
    }

    .card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center;
    }

    .card-content {
        padding: 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 200px;
        /* Prøv deg frem mellom 180–240px */
    }

    .card-content h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: var(--primary);
    }

    .card-content p {
        flex-grow: 1;
        font-size: 0.95rem;
        color: #555;
    }

    .read-more {
        margin-top: 20px;
        align-self: flex-start;
        background: var(--secondary);
        color: #0056b3;
        padding: 8px 16px;
        border-radius: 5px;
        text-decoration: none;
        transition: background 0.3s;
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
</head>

<body>
    <header>
        <div class="logo">
            <img src="Bilder/logo.png" alt="Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <nav>
            <ul>
                <li><a href="../index.php">Hjem</a></li>
                <li><a href="../Backend/login.php">Logg inn</a></li>
                <li><a href="nyheter.php">Nyheter</a></li>
                <li><a href="Trenere.html">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <div class="hero">
        <h1>Siste Nyheter</h1>

        <section class="news-section">
            <div class="news-header">
                <h2>Vinteren 2025</h2>
            </div>

            <div class="news-grid">
                <div class="card">
                    <img src="Bilder/news1.jpg" alt="Nyhet" />
                    <div class="card-content">
                        <h3>Nytt samarbeid med lokale skoler</h3>
                        <p>
                            Vi lanserer et nytt prosjekt sammen med ungdomsskoler i området
                            for å fremme friidrett blant unge.
                        </p>
                        <a href="#" class="read-more">Les mer</a>
                    </div>
                </div>
                <div class="card">
                    <img src="Bilder/news2.jpg" alt="Nyhet" />
                    <div class="card-content">
                        <h3>Bootcamp sesongen starter opp!</h3>
                        <p>
                            Gjør deg klar for høy intensitet og fellesskap! Meld deg på
                            vårens første bootcamp i dag.
                        </p>
                        <a href="#" class="read-more">Les mer</a>
                    </div>
                </div>
                <div class="card">
                    <img src="Bilder/news3.jpg" alt="Nyhet" />
                    <div class="card-content">
                        <h3>Årets første løp gikk av stabelen</h3>
                        <p>
                            Se bilder og resultater fra det populære vinterløpet på
                            Eggemoen. Takk til alle som deltok!
                        </p>
                        <a href="#" class="read-more">Les mer</a>
                    </div>
                </div>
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
                    <li><a href="../index.php">Hjem</a></li>
                    <li><a href="../Backend/Medlem/member_soknad.php">Bli Medlem</a></li>
                    <li><a href="nyheter.php">Nyheter</a></li>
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