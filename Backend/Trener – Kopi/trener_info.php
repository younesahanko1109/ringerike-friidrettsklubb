<?php
session_start();
require '../supabase_connect.php';

// Sjekk om trener er innlogget
if (!isset($_SESSION['trener_id'])) {
    header("Location: ../bruker_login.php");
    exit();
}
$trener_id = $_SESSION['trener_id'];

// 1) Hent ut sidenummer fra query (default 1)
$page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;

// 2) Definer hvor mange arrangementer per side
$limit = 5;
$offset = ($page - 1) * $limit;

// 3) Tell totalen for arrangementene til denne treneren
$countStmt = $pdo->prepare("
    SELECT COUNT(*) 
      FROM arrangement 
     WHERE trener_id = :tr_id
");
$countStmt->execute([':tr_id' => $trener_id]);
$totalCount = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($totalCount / $limit);

// 4) Hent akkurat de 5 arrangementene for gjeldende side
$sql_arrangement = "
    SELECT dato, tid, sted, type, beskrivelse
      FROM arrangement
     WHERE trener_id = :tr_id
  ORDER BY dato ASC
     LIMIT :limit
    OFFSET :offset
";
$stmt_arrangement = $pdo->prepare($sql_arrangement);
$stmt_arrangement->bindValue(':tr_id',  $trener_id, PDO::PARAM_INT);
$stmt_arrangement->bindValue(':limit',  $limit,     PDO::PARAM_INT);
$stmt_arrangement->bindValue(':offset', $offset,    PDO::PARAM_INT);
$stmt_arrangement->execute();
$arrangementer = $stmt_arrangement->fetchAll(PDO::FETCH_ASSOC);

// Hent trenerens navn
$sql_trener = "SELECT navn FROM Trenere WHERE trener_id = :trener_id";
$stmt_trener = $pdo->prepare($sql_trener);
$stmt_trener->execute([':trener_id' => $trener_id]);
$trener = $stmt_trener->fetch(PDO::FETCH_ASSOC);

// Hent trenerens treningsgrupper
$sql_grupper = "SELECT g.kull, g.treningsdager, g.beskrivelse
                FROM Trener_Gruppe tg
                JOIN Treningsgrupper g ON tg.gruppe_id = g.gruppe_id
                WHERE tg.trener_id = :trener_id";
$stmt_grupper = $pdo->prepare($sql_grupper);
$stmt_grupper->execute([':trener_id' => $trener_id]);
$grupper = $stmt_grupper->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trenerinfo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
}

.sidebar {
    position: fixed;
    left: -260px;
    top: 0;
    height: 100vh;
    width: 260px;
    background-color: #2c3e50;
    color: white;
    padding: 20px;
    transition: left 0.3s ease;
    z-index: 1000;
}

.sidebar.active {
    left: 0;
}

.sidebar h4 {
    margin-bottom: 20px;
    font-weight: bold;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px 0;
    transition: 0.3s;
}

.sidebar a:hover {
    color: #1abc9c;
    text-decoration: underline;
}

.hamburger {
    position: absolute;
    top: 20px;
    left: 20px;
    background-color: #2c3e50;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    z-index: 1101;
    cursor: pointer;
}

.hamburger.hidden {
    display: none;
}

.content {
    transition: margin-left 0.3s ease;
    padding: 30px;
    padding-top: 60px;
    margin-left: 0;
}

.sidebar.active ~ .content {
    margin-left: 270px;
}

.section {
    margin-top: 20px;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

h2,
h3 {
    text-align: center;
    font-weight: bold;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    background-color: #e9ecef;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
}

.logout-button {
    display: inline-block;
    background-color: #c0392b;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
}

.logout-button:hover {
    background-color: #e74c3c;
}

.card-tile {
    background-color: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    text-align: center;
    transition: 0.3s;
    height: 100%;
}

.card-tile:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-3px);
}

.card-tile i {
    font-size: 30px;
    color: #1abc9c;
    margin-bottom: 10px;
}


/* —— Små, høyrejusterte pagineringsknapper —— */
.pagination {
    /* sørger for at nav-en strekker seg hele bredden om du ønsker */
    width: 100%;
    display: flex;
    justify-content: flex-end;
    margin-top: 1rem;
}

.pagination .page-item {
    margin: 0 0.25rem;
}

.pagination .page-link {
    padding: 0.25rem 0.5rem;  /* mindre padding */
    font-size: 0.875rem;      /* litt mindre tekst */
    border-radius: 0.25rem;   /* slankere hjørner */
}

.pagination .page-item.active .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}


/* Mobiltilpasning */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        left: -100%;
        padding-top: 80px;
    }

    .sidebar.active {
        left: 0;
    }

    .hamburger {
        left: 10px;
    }

    .hamburger.hidden {
        display: block;
    }

    .content {
        padding: 10px;
        margin-left: 0 !important;
    }

    form {
        width: 100%;
        max-width: 80%;
        padding: 20px;
    }
}

@media (max-width: 576px) {
    .content .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>



</head>

<body>
    <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar" id="sidebar">
        <h4>Trenermeny</h4>
        <a href="add_trener_gruppe.php">Legg til deg selv i gruppe</a>
        <a href="manage_treningsgrupper.php">Administrer grupper</a>
        <a href="add_arrangement.php">Opprett arrangement</a>
        <a href="manage_arrangement.php">Administrer arrangement</a>
        <a href="add_bootcamp_result.php">Legg til bootcampresultat</a>
        <a href="manage_bootcamp_result.php">Administrer bootcamp</a>
        <a href="add_friidrett_result.php">Legg til friidrett</a>
        <a href="manage_friidrett_result.php">Administrer friidrett</a>
        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

    <div class="content">
        <h2>
            Velkommen,
            <?php echo htmlspecialchars($trener['navn']); ?>!
        </h2>

        <div class="section">
            <h3 class="mb-4">Hurtigtilgang</h3>
            <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
                <div class="col">
                    <a href="add_trener_gruppe.php" class="text-decoration-none text-dark">
                        <div class="card-tile">
                            <i class="fas fa-users"></i>
                            <h5>Legg til deg selv i gruppe</h5>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="add_arrangement.php" class="text-decoration-none text-dark">
                        <div class="card-tile">
                            <i class="fas fa-calendar-plus"></i>
                            <h5>Opprett nytt arrangement</h5>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="add_bootcamp_result.php" class="text-decoration-none text-dark">
                        <div class="card-tile">
                            <i class="fas fa-dumbbell"></i>
                            <h5>Legg til bootcampresultat</h5>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="add_friidrett_result.php" class="text-decoration-none text-dark">
                        <div class="card-tile">
                            <i class="fas fa-running"></i>
                            <h5>Legg til friidrettsresultat</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

  <div class="content">
    <div class="section">
        <h3 class="mb-4">Dine Treningsgrupper</h3>
        <?php if (count($grupper) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success text-center">
                    <tr>
                        <th>Kull</th>
                        <th>Treningsdager</th>
                        <th>Beskrivelse</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grupper as $gruppe): ?>
                    <tr>
                        <td><?= htmlspecialchars($gruppe['kull']) ?></td>
                        <td><?= htmlspecialchars($gruppe['treningsdager']) ?></td>
                        <td><?= htmlspecialchars($gruppe['beskrivelse']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p>Du er ikke registrert i noen treningsgrupper.</p>
        <?php endif; ?>
    </div>

<div class="section">
    <h3 class="mb-4">Dine Arrangementer</h3>

    <?php if (count($arrangementer) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success text-center">
                    <tr>
                        <th>Dato</th>
                        <th>Tid</th>
                        <th>Sted</th>
                        <th>Type</th>
                        <th>Beskrivelse</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($arrangementer as $arr): ?>
                    <tr>
                        <td><?= htmlspecialchars($arr['dato']) ?></td>
                        <td><?= htmlspecialchars($arr['tid']) ?></td>
                        <td><?= htmlspecialchars($arr['sted']) ?></td>
                        <td><?= htmlspecialchars($arr['type']) ?></td>
                        <td><?= htmlspecialchars($arr['beskrivelse']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <nav aria-label="Sidepaginering" class="mt-4 w-100 d-flex justify-content-end">
      <ul class="pagination">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= max(1,$page-1) ?>">Forrige</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= min($totalPages,$page+1) ?>">Neste</a>
        </li>
      </ul>
    </nav>

    <?php else: ?>
        <p>Du har ingen registrerte arrangementer.</p>
    <?php endif; ?>
</div>


    <script>
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburgerBtn");

    function toggleSidebar() {
        sidebar.classList.toggle("active");
        hamburger.classList.add("hidden");
    }

    document.addEventListener("click", function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnHamburger = hamburger.contains(event.target);

        if (
            !isClickInsideSidebar &&
            !isClickOnHamburger &&
            sidebar.classList.contains("active")
        ) {
            sidebar.classList.remove("active");
            hamburger.classList.remove("hidden");
        }
    });
    </script>
</body>

</html>