<?php
require __DIR__ . '/supabase_connect.php';
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
				    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Våre Trenere</title>
    <link rel="icon" type="image/png" href="Bilder/logo.png" />

    <style>
    * {
        box-sizing: border-box;
    }
	/* Sørger for at menyen ligger øverst over bilder og annet innhold */
nav,
.menu-toggle,
nav.active ul {
  z-index: 1000;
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

    .nyheter-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .nyhet-kort {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .nyhet-bilde {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .nyhet-innhold {
        padding: 20px;
    }

    .nyhet-innhold h2 {
        margin-top: 0;
    }

    .nyhet-innhold .dato {
        color: gray;
        font-size: 0.9em;
        margin-bottom: 10px;
    }

    @media (max-width: 600px) {
        .nyhet-kort {
            width: 100%;
        }
    }


    .trenere-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .trenere-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .trener-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .trener-card:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.15);
    }

    .trener-card img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        object-position: center;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        filter: brightness(0.95);
    }

    .trener-card-content {
        padding: 20px;
        flex-grow: 1;
    }

    .trener-card h4 {
        font-size: 1.3rem;
        color: #0056b3;
        margin-bottom: 10px;
    }

    .trener-card p {
        margin: 6px 0;
        color: #444;
        font-size: 0.95rem;
    }

    .trener-card .kontakt-btn {
        margin-top: 15px;
        background-color: #0056b3;
        color: white;
        padding: 10px;
        text-align: center;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        display: block;
        transition: background 0.2s ease;
    }

    .trener-card .kontakt-btn:hover {
        background-color: #003f85;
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
        <h1>Våre Trenere</h1>
        <div class="trenere-container">
            <?php
        $stmt = $pdo->query("SELECT navn, epost, telefon, spesialitet, erfaring, bildet_trener FROM Trenere");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
            <div class="trener-card">
                <?php if (!empty($row['bildet_trener'])): ?>
                <img src="<?= htmlspecialchars($row['bildet_trener']) ?>" alt="Bilde av trener">
                <?php endif; ?>
                <h4><?= htmlspecialchars($row['navn']) ?></h4>
                <p><strong>E-post:</strong> <?= htmlspecialchars($row['epost']) ?></p>
                <p><strong>Telefon:</strong> <?= htmlspecialchars($row['telefon']) ?></p>
                <p><strong>Spesialitet:</strong> <?= htmlspecialchars($row['spesialitet']) ?></p>
                <p><strong>Erfaring:</strong> <?= htmlspecialchars($row['erfaring']) ?></p>
            </div>
            <?php endwhile; ?>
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