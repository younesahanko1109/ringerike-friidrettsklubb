<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ringerike Friidrettsklubb</title>
    <link rel="icon" type="image/png" href="Frontend/Bilder/logo.png" />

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
        margin: 0;
        font-size: 2.5rem;
        color: #0056b3;
    }

    .hero p {
        color: #0056b3;
        margin: 20px 0;
        font-size: 1.2rem;
    }

    .buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-bottom: 40px;
    }

    .buttons a {
        padding: 15px 25px;
        background-color: #0056b3;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-weight: bold;
    }

    .tilbud_hos_oss {
        font-size: 2rem;
        margin-bottom: 30px;
    }

    .trainer-section {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        padding: 0 20px 50px;
    }

    .trainer-card {
        text-align: center;
        transition: transform 0.3s ease;
        position: relative;
        cursor: pointer;
    }

    .trainer-card img {
        width: 250px;
        height: 250px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 10px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .trainer-card:hover img {
        transform: scale(1.15);
        box-shadow: 0 0 25px rgba(255, 255, 255, 0.9), 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    .trainer-card p {
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .trainer-card:hover p {
        color: #0056b3;
        text-decoration: underline;
    }


    .trainer-card:nth-child(1) img {
        animation-delay: 0.5s;
    }

    .trainer-card:nth-child(2) img {
        animation-delay: 1s;
    }

    .trainer-card:nth-child(3) img {
        animation-delay: 1.5s;
    }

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

    .section-divider {
        border: none;
        height: 2px;
        width: 100%;
        max-width: 1200px;
        /* 👈 samme som trainer-section */
        margin: 40px auto;
        background-color: #0056b3;
        opacity: 0.6;
    }

    /* --- Hover for buttons --- */
    .buttons a:hover {
        background-color: #003d80;
        transform: scale(1.05);
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }


    nav ul li a {
        transition: all 0.3s ease;
    }


    nav ul li a:hover {
        background-color: rgba(255, 255, 255, 0.1);
        padding: 8px 12px;
        border-radius: 5px;
    }


    .trainer-card:hover img {
        transform: scale(1.05);
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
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

    /* --- Hover effect for nyhet article --- */
    section h3:hover {
        text-decoration: underline;
        cursor: pointer;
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
            <img src="Frontend/Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" />
            <span>Ringerike Friidrettsklubb</span>
        </div>
        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav id="navbar">
            <ul>
                <li><a href="index.php">Hjem</a></li>
                <li><a href="Frontend/om_oss.php">Om oss</a></li>
                <li><a href="Backend/login.php">Logg inn</a></li>
                <li><a href="Frontend/nyheter.php">Nyheter</a></li>
                <li><a href="Frontend/trenere.php">Trenere</a></li>
                <li><a href="https://bootcamphonefoss.no/omoss">Bootcamp</a></li>
            </ul>
        </nav>
    </header>

    <div class="hero">
        <h1>Velkommen til Ringerike Friidrettsklubb</h1>
        <p>Opplev gleden ved friidrett! Bli med i dag.</p>
        <div class="buttons">
            <a href="https://www.minidrett.no/">Min idrett</a>
            <a href="Backend/login.php">Logg inn</a>
            <a href="Frontend/arrangement.php">Arrangementer</a>
        </div>

        <p class="tilbud_hos_oss">Tilbud hos oss</p>

        <section class="trainer-section">
            <div class="trainer-card" onclick="window.location.href='Frontend/loping.php'">
                <img src="Frontend/Bilder/running.png" alt="Løping" />
                <p>Løping</p>
            </div>
            <div class="trainer-card" onclick="window.location.href='Frontend/hekk.php'">
                <img src="Frontend/Bilder/hekk.jpg" alt="Kulestøt" />
                <p>Hekk</p>
            </div>
            <div class="trainer-card" onclick="window.location.href='Frontend/hopp.php'">
                <img src="Frontend/Bilder/Stille_lengde.jpg" alt="Hopp" />
                <p>Hopp</p>
            </div>
        </section>

        <hr class="section-divider" />



        <?php
        require __DIR__ . '/Backend/supabase_connect.php';

        // Hent siste nyhet
        $sql = "SELECT tittel, innhold, bilde_url, opprettet_dato 
                FROM nyheter 
                ORDER BY opprettet_dato DESC 
                LIMIT 1";
        $stmt = $pdo->query($sql); $siste_nyhet =
      $stmt->fetch(PDO::FETCH_ASSOC); ?>

        <?php if ($siste_nyhet): ?>
        <section>
            <h2 style="color: #0056b3">Siste Nytt</h2>
            <div style="max-width: 800px; margin: auto">
                <h3 style="color: #0056b3">
                    <?= htmlspecialchars($siste_nyhet['tittel']) ?>
                </h3>
                <?php if (!empty($siste_nyhet['bilde_url'])): ?>
                <img src="<?= htmlspecialchars($siste_nyhet['bilde_url']) ?>" alt="Nyhetsbilde" style="
              max-width: 100%;
              height: auto;
              border-radius: 10px;
              margin: 20px 0;
            " />
                <?php endif; ?>
                <p><?= nl2br(htmlspecialchars($siste_nyhet['innhold'])) ?></p>
                <a href="Frontend/nyheter.php" style="
              display: inline-block;
              margin-top: 20px;
              padding: 10px 20px;
              background-color: #0056b3;
              color: white;
              text-decoration: none;
              border-radius: 5px;
            ">Se flere nyheter</a>
            </div>
        </section>
        <?php endif; ?>

        <section style="padding-top: 30px">
            <p>Vil du bli vår første samarbeidspartner?</p>

            <a href="Frontend/om_oss.php"> Lær mer om oss her:</a>
        </section>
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