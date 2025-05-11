<?php
session_start();
require __DIR__ . '/../supabase_connect.php';

// Paginering
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1); // Sikre gyldig side
$offset = ($page - 1) * $limit;

// Tell totalt antall trenere
$totalCount = $pdo->query("SELECT COUNT(*) FROM Trenere")->fetchColumn();
$totalPages = ceil($totalCount / $limit);

// Hent trenere for gjeldende side
$sql = "SELECT * FROM Trenere ORDER BY trener_id ASC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrer Trenere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png">
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
    }

    body.sidebar-open .content {
        margin-left: 260px;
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
        overflow-y: auto;
        /* Scrollbar når innholdet blir for langt */
    }

    .accordion-button:focus {
        box-shadow: none;
        outline: none;
        /* Fjern blå kant når trykket */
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
        position: fixed;
        top: 10px;
        left: 10px;
        background-color: #2c3e50;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 5px;
        z-index: 1101;
        /* Viktig for mobilvisning */
        cursor: pointer;
    }

    .hamburger.hidden {
        display: none;
    }

    .content {
        margin-left: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        flex-direction: column;
        text-align: center;
        transition: margin-left 0.3s ease;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    th {
        background-color: #1abc9c;
        color: white;
        text-align: left;
        padding: 12px 15px;
        font-size: 16px;
        font-weight: bold;
    }

    td {
        padding: 10px 15px;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    td:last-child {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    td:last-child button {
        width: 100%;
    }

    input,
    select {
        padding: 6px;
        margin-top: 4px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        width: 100%;
        min-width: 160px;
        max-width: 220px;
        box-sizing: border-box;
    }

    form {
        max-width: 600px;
        min-width: 600px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    button {
        margin-top: 20px;
        padding: 12px 20px;
        border: none;
        background-color: #1abc9c;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #17a589;
    }

    /*ipad*/

    @media (max-width: 1024px) {
        form {
            max-width: 80%;
        }

        .sidebar.active+.content form {
            margin-left: 260px;
            max-width: calc(100% - 280px);
            /* ekstra luft */
        }
    }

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
        <h4 class="text-white">Meny</h4>
        <div class="accordion accordion-flush" id="sidebarAccordion">
            <!-- Medlemmer -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseMedlemmer">
                        Medlemmer
                    </button>
                </h2>
                <div id="collapseMedlemmer" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_members.php" class="d-block text-white mb-1">Legg til medlem</a>
                        <a href="add_payment.php" class="d-block text-white mb-1">Legg til betaling</a>
                        <a href="manage_members.php" class="d-block text-white mb-1">Administrer medlemmer</a>
                        <a href="manage_medlem_soknad.php" class="d-block text-white mb-1">Medlemsforespørsler</a>
                        <a href="manage_payments.php" class="d-block text-white">Administrer betalinger</a>
                    </div>
                </div>
            </div>
            <!-- Arrangementer -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseArrangementer">
                        Arrangementer
                    </button>
                </h2>
                <div id="collapseArrangementer" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_arrangement.php" class="d-block text-white mb-1">Legg til arrangement</a>
                        <a href="add_bootcamp_result.php" class="d-block text-white mb-1">Legg til Bootcamp-resultat</a>
                        <a href="add_friidrett_result.php" class="d-block text-white mb-1">Legg til
                            friidrettsresultat</a>
                        <a href="add_member_arrangement.php" class="d-block text-white mb-1">Legg til medlem i
                            arrangement</a>
                        <a href="manage_arrangement.php" class="d-block text-white mb-1">Administrer arrangement</a>
                        <a href="manage_bootcamp_result.php" class="d-block text-white mb-1">Administrer
                            Bootcamp-resultat</a>
                        <a href="manage_friidrett_result.php" class="d-block text-white mb-1">Administrer
                            friidrettsresultat</a>
                        <a href="manage_member_arrangement.php" class="d-block text-white">Administrer deltakere</a>
                    </div>
                </div>
            </div>
            <!-- Grupper og Trenere -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseGrupper">
                        Grupper og Trenere
                    </button>
                </h2>
                <div id="collapseGrupper" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_trener.php" class="d-block text-white mb-1">Legg til trener</a>
                        <a href="add_treningsgruppe.php" class="d-block text-white mb-1">Legg til treningsgruppe</a>
                        <a href="manage_trenere.php" class="d-block text-white mb-1">Administrer trenere</a>
                        <a href="manage_treningsgrupper_oversikt.php"
                            class="d-block text-white mb-1">Treningsgruppeoversikt</a>
                        <a href="manage_treningsgrupper.php" class="d-block text-white">Administrer treningsgrupper</a>
                    </div>
                </div>
            </div>
            <!-- Administrator -->
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white px-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapseAdmin">
                        Administrator
                    </button>
                </h2>
                <div id="collapseAdmin" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">
                    <div class="accordion-body px-3">
                        <a href="add_admin.php" class="d-block text-white mb-1">Legg til admin</a>
                        <a href="Nyheter/add_nyheter.php" class="d-block text-white mb-1">Legg til nyhet</a>
                        <a href="manage_admin.php" class="d-block text-white mb-1">Administrer admin</a>
                        <a href="Nyheter/manage_nyheter.php" class="d-block text-white">Administrer nyheter</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-danger w-100 mt-4">
            <i class="fas fa-sign-out-alt me-2"></i>Logg ut
        </a>
    </div>

    <div class="content">
        <h2>Administrer Trenere</h2>
        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
            unset($_SESSION['error']);
        }

        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM Trenere ORDER BY trener_id ASC";
        $stmt = $pdo->query($sql);
        ?>

        <div class="table-wrapper">
            <table border="1">
                <tr>
                    <th>ID</th>
                    <th>Navn</th>
                    <th>E-post</th>
                    <th>Telefon</th>
                    <th>Spesialitet</th>
                    <th>Erfaring</th>
                    <th>Passord</th>
                    <th>Bilde</th>
                    <th>Handling</th>
                </tr>

                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <form action="process_trener.php" method="POST" enctype="multipart/form-data">
                        <td><?= $row['trener_id'] ?></td>
                        <td><input type="text" name="navn" value="<?= htmlspecialchars($row['navn']) ?>" required></td>
                        <td><input type="email" name="epost" value="<?= htmlspecialchars($row['epost']) ?>" required>
                        </td>
                        <td><input type="tel" name="telefon" value="<?= htmlspecialchars($row['telefon']) ?>" required>
                        </td>
                        <td><input type="text" name="spesialitet" value="<?= htmlspecialchars($row['spesialitet']) ?>">
                        </td>
                        <td><input type="text" name="erfaring" value="<?= htmlspecialchars($row['erfaring']) ?>"></td>
                        <td><input type="password" name="passord" value="<?= htmlspecialchars($row['passord']) ?>"
                                required></td>
                        <td>
                            <?php if (!empty($row['bildet_trener'])): ?>
                            <img src="<?= htmlspecialchars($row['bildet_trener']) ?>" width="100"><br>
                            <button type="submit" name="action" value="delete_image" class="btn btn-danger btn-sm mt-1"
                                onclick="return confirm('Slette bildet?')">Slett bilde</button>

                            <?php else: ?>
                            Ingen bilde<br>
                            <?php endif; ?>
                            <input type="file" name="bilde">
                        </td>
                        <td>
                            <input type="hidden" name="trener_id" value="<?= $row['trener_id'] ?>">
                            <button type="submit" name="action" value="update"
                                class="btn btn-warning w-100 py-2 rounded" style="font-size: 1rem;">Oppdater</button>

                            <button type="submit" name="action" value="delete" class="btn btn-danger w-100 py-2 rounded"
                                style="font-size: 1rem;"
                                onclick="return confirm('Er du sikker på at du vil slette denne treneren?')">Slett</button>

                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </table>

        </div>
        <!-- Paginering nederst -->
        <!-- Paginering nederst -->
        <nav aria-label="Sidepaginering" class="mt-4 w-100 d-flex justify-content-end">
            <ul class="pagination">
                <!-- Forrige knapp -->
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= max(1, $page - 1) ?>" tabindex="-1">Forrige</a>
                </li>

                <!-- Sidetall -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>

                <!-- Neste knapp -->
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= min($totalPages, $page + 1) ?>">Neste</a>
                </li>
            </ul>
        </nav>



        <br>
        <a href="add_trener.php"><button>Tilbake til Legg til Trener</button></a>
        <br>
        <a href="start_side.php"><button>Tilbake til forsiden</button></a>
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