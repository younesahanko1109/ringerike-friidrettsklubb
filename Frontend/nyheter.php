<?php
require __DIR__ . '/supabase_connect.php';

$stmt = $pdo->query("SELECT * FROM nyheter ORDER BY opprettet_dato DESC");
$nyheter = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nyheter - Ringerike FIK</title>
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

    .hero {
        text-align: center;
        padding: 50px 20px;
        background: linear-gradient(to bottom right, #d9eaff, #ffffff);
    }

    .hero h1 {
        font-size: 2.5rem;
        color: #0056b3;
        margin: 0;
    }

    .nyheter-container {
        max-width: 1000px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .nyhet-rad {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #ffffff;
        /* Lys bakgrunnsfarge som skiller seg ut fra blått */
        padding: 20px;
        margin-bottom: 20px;
        gap: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }


    .nyhet-rad img {
        width: 200px;
        height: 130px;
        object-fit: cover;
        border-radius: 5px;
    }

    .nyhet-innhold {
        flex: 1;
    }

    .nyhet-innhold h2 {
        font-size: 1.4rem;
        margin: 0 0 10px 0;
        color: #0056b3;
    }

    .nyhet-innhold .dato {
        color: gray;
        font-size: 0.85rem;
        margin-bottom: 10px;
    }

    .nyhet-innhold p {
        margin: 0;
        color: #444;
        line-height: 1.5;
    }

    @media (max-width: 700px) {
        .nyhet-rad {
            flex-direction: column;
            align-items: flex-start;
        }

        .nyhet-rad img {
            width: 100%;
            height: auto;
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
        margin-top: 10px;

    }

    .footer-section button {
        background: #ffcc00;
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
        margin: 0 10px;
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
        <div class="logo" style="display: flex; align-items: center">
            <img src="Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" style="height: 50px; margin-right: 10px" />
            <span style="font-size: 1.5rem; font-weight: bold">Ringerike Friidrettsklubb</span>
        </div>
        <nav>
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
        <h1>Nyheter</h1>

        <div class="nyheter-container">
            <?php foreach ($nyheter as $nyhet): ?>
            <div class="nyhet-rad">
                <?php if (!empty($nyhet['bilde_url'])): ?>
                <img src="<?= htmlspecialchars($nyhet['bilde_url']) ?>" alt="Nyhetsbilde" />
                <?php endif; ?>
                <div class="nyhet-innhold">
                    <h2><?= htmlspecialchars($nyhet['tittel']) ?></h2>
                    <div class="dato">
                        Publisert:
                        <?= date('d.m.Y', strtotime($nyhet['opprettet_dato'])) ?>
                    </div>
                    <p><?= nl2br(htmlspecialchars($nyhet['innhold'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Kontakt Oss</h3>
                <p>E-post: ringerike.friidrett@gmail.no</p>
                <p>Telefon: 93073654</p>
                <p>Adresse: Friidrettsstadion, Ringeriksgata 13, Hønefoss</p>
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
        <div class="social-icons" style="margin-top: 20px">
            <a href="#">Facebook</a>
            <a href="#">Instagram</a>
            <a href="#">Twitter</a>
        </div>
        <p style="margin-top: 10px">
            &copy; 2025 Ringerike Friidrettsklubb. Alle rettigheter reservert.
        </p>
    </footer>
</body>

</html>