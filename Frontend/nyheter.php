<?php
session_start();
require __DIR__ . '/supabase_connect.php';

// 1) Hent søk og sidetall
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page   = isset($_GET['page'])   ? max((int)$_GET['page'], 1) : 1;

// 2) Sett limit = 10, regn ut offset
$limit  = 4;
$offset = ($page - 1) * $limit;

// 3) Bygg WHERE‐bit om søk er utført
$where  = '';
$params = [];
if ($search !== '') {
    if (ctype_digit($search)) {
        // Eksakt ID‐søk når bruker skriver kun tall
        $where              = 'WHERE nyhet_id = :idExact';
        $params[':idExact'] = (int)$search;
    } else {
        // Delvis søk i tittel ellers
        $where             = 'WHERE tittel ILIKE :f';
        $params[':f']      = "%{$search}%";
    }
}

// 4) Tell opp totalen (for å finne antall sider)
$countSql = "SELECT COUNT(*) FROM nyheter $where";
$countStmt = $pdo->prepare($countSql);
foreach ($params as $k => $v) {
    // bind både INT og STR som PDO::PARAM_STR fungerer fint her
    $countStmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$countStmt->execute();
$totalCount = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($totalCount / $limit);

// 5) Hent de 10 radene for aktuell side
$dataSql = "
    SELECT *
      FROM nyheter
    $where
    ORDER BY opprettet_dato DESC, nyhet_id DESC

    LIMIT :limit
   OFFSET :offset
";
$stmt = $pdo->prepare($dataSql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$nyheter = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nyheter - Ringerike FIK</title>

    <link rel="icon" type="image/png" href="Bilder/logo.png" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />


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
    /* eksisterende toggle-regler */
    nav ul {
        display: none;
    }
    .menu-toggle {
        display: flex;
    }

    /* Nye mobiltilpasninger */
    body, html {
        width: 100%;
        overflow-x: hidden;
    }

    .nyheter-container {
        padding: 0 10px;
    }

    .nyhet-rad {
        flex-direction: column;
        align-items: flex-start;
    }
    .nyhet-rad img {
        width: 100%;
        height: auto;
        margin-bottom: 12px;
        border-radius: 5px;
    }
    .nyhet-innhold {
        width: 100%;
        word-break: break-word;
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
</style>



</head>

<body>
    <header>
        <div class="logo" style="display: flex; align-items: center">
            <img src="Bilder/logo.png" alt="Ringerike Friidrettsklubb Logo" style="height: 50px; margin-right: 10px" />
            <span style="font-size: 1.5rem; font-weight: bold">Ringerike Friidrettsklubb</span>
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
<h1 class="fw-bold">Nyheter</h1>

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

<!-- Etter tabellen -->
<?php if ($totalPages > 1): ?>
<nav aria-label="Sidepaginering" class="mt-4 w-100 d-flex justify-content-end">
  <ul class="pagination">
    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= max(1, $page - 1) ?>">
        Forrige
      </a>
    </li>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
      <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>">
        <?= $i ?>
      </a>
    </li>
    <?php endfor; ?>
    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
      <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= min($totalPages, $page + 1) ?>">
        Neste
      </a>
    </li>
  </ul>
</nav>
<?php endif; ?>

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