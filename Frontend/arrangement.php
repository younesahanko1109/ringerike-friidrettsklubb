<?php
session_start();
require __DIR__ . '/supabase_connect.php';

// 1) Hent sidetall fra query (default = 1)
$page   = isset($_GET['page'])   ? max((int)$_GET['page'], 1) : 1;

// 2) Sett limit og regn ut offset
$limit  = 4;
$offset = ($page - 1) * $limit;

// 3) Tell totalt antall arrangementer
$countSql  = "SELECT COUNT(*) FROM arrangement";
$countStmt = $pdo->query($countSql);
$totalCount = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($totalCount / $limit);

// 4) Hent arrangementer for aktuell side
$dataSql = "
    SELECT a.*, t.navn AS trener_navn 
      FROM arrangement a 
 LEFT JOIN trenere t ON a.trener_id = t.trener_id 
 ORDER BY dato DESC, tid DESC
    LIMIT :limit
   OFFSET :offset
";
$stmt = $pdo->prepare($dataSql);
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$arrangementer = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
					    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Arrangementer - Ringerike FIK</title>
	  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />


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
/* Legg dette nederst i CSS-en din */
.hero h1 {
  /* Øker avstanden under tittelen */
  margin-bottom: 50px;
}

/* Alternativt kan du gi grid’en litt luft over seg */
.arrangement-grid {
  margin-top: 30px;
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
.pagination {
  display: flex;
  flex-wrap: wrap;
  justify-content: end; /* eller center om du vil ha den midtstilt */
  gap: 0.25rem;
  margin-top: 2rem;
  margin-bottom: 2rem;
}

.pagination .page-item {
  display: inline;
}

.pagination .page-link {
  color: #0d6efd;
  background-color: #fff;
  border: 1px solid #dee2e6;
  padding: 0.4rem 0.75rem;  /* ← Høyere enn nyhetssiden */
  font-size: 0.875rem;
  border-radius: 0.25rem;
  font-weight: 500;
  line-height: 1;            /* smal høyde */
  text-decoration: none;
  transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
}

.pagination .page-link:hover {
  background-color: #e9ecef;
}

.pagination .page-item.active .page-link {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}

.pagination .page-item.disabled .page-link {
  color: #6c757d;
  background-color: #f8f9fa;
  border-color: #dee2e6;
  pointer-events: none;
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

    .container {
        max-width: 1100px;
        margin: 0 auto;
    }

    h1 {
        text-align: center;
        margin-bottom: 40px;
    }

    .arrangement-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .arrangement-kort {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .arrangement-kort h2 {
        margin-top: 0;
        color: #2c3e50;
    }

    .arrangement-kort .felt {
        margin-bottom: 8px;
    }

    .arrangement-kort .label {
        font-weight: bold;
        color: #555;
    }

    @media (max-width: 600px) {
        .arrangement-kort {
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
    <div class="container">
        <h1 class="fw-bold">Kommende arrangementer</h1>
        <div class="arrangement-grid">
            <?php foreach ($arrangementer as $arr): ?>
            <div class="arrangement-kort">
                <!-- Ny "Type"-kolonne -->
                <div class="felt">
                    <span class="label">Type:</span>
                    <?= htmlspecialchars($arr['type']) ?>
                </div>

                <div class="felt">
                    <span class="label">Dato:</span>
                    <?= date('d.m.Y', strtotime($arr['dato'])) ?>
                </div>
                <div class="felt">
                    <span class="label">Tid:</span>
                    <?= $arr['tid'] ? date('H:i', strtotime($arr['tid'])) : 'Ikke angitt' ?>
                </div>
                <div class="felt">
                    <span class="label">Sted:</span>
                    <?= htmlspecialchars($arr['sted']) ?>
                </div>
                <div class="felt">
                    <span class="label">Beskrivelse:</span><br>
                    <?= nl2br(htmlspecialchars($arr['beskrivelse'])) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


           <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Sidepaginering" class="mt-4 w-100 d-flex justify-content-end">
              <ul class="pagination">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                  <a class="page-link" href="?page=<?= max(1, $page - 1) ?>">Forrige</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                  <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                  <a class="page-link" href="?page=<?= min($totalPages, $page + 1) ?>">Neste</a>
                </li>
              </ul>
            </nav>
            <?php endif; ?>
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