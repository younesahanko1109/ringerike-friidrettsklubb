<?php
session_start();
require __DIR__ . '/../supabase_connect.php';
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Administrer Medlem-Arrangement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="../../Frontend/Bilder/logo.png" />
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        display: flex;
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
    }

    .sidebar {
        height: 100vh;
        width: 250px;
        position: fixed;
        background-color: #2c3e50;
        color: white;
        padding: 20px;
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

    .content {
        margin-left: 270px;
        width: calc(100% - 270px);
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        flex-direction: column;
        text-align: center;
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


    tr:hover {
        background-color: #f5f5f5;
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
        /* 👈 Gjør denne fast, så det alltid ser likt ut */
        max-width: 220px;
        /* (valgfritt, så det ikke blir FOR bredt) */
        box-sizing: border-box;
        /* Sikrer padding inkluderes */
    }



    form {
        max-width: 600px;
        min-width: 600px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    form label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
        text-align: left;
    }

    form input,
    form select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        margin-top: 15px;
        padding: 10px 15px;
        border: none;
        background-color: #1abc9c;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #17a589;
    }

    @media (max-width: 768px) {
        .sidebar {
            display: none;
        }

        .content {
            margin-left: 0;
            width: 100%;
            padding: 10px;
        }

        form {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4>Adminpanel</h4>
        <a href="add_members.php"><i class="fas fa-user-plus me-2"></i>Legg til Medlem</a>
        <a href="add_arrangement.php"><i class="fas fa-user-shield me-2"></i>Legg til arrangementer</a>
        <a href="add_friidrett_result.php"><i class="fas fa-running me-2"></i>Legg til friidrett Resultat</a>
        <a href="add_bootcamp_result.php"><i class="fas fa-dumbbell me-2"></i>Legg til Bootcamp Resultat</a>
        <a href="add_payment.php"><i class="fas fa-credit-card me-2"></i>Legg til Betaling</a>
        <a href="add_trener.php"><i class="fas fa-user-tie me-2"></i>Legg til Trener</a>
        <a href="Nyheter/add_nyheter.php"><i class="fas fa-newspaper me-2"></i>Legg til Nyhet</a>
        <a href="add_admin.php"><i class="fas fa-user-shield me-2"></i>Legg til Admin</a>
        <a href="start_side.php"><i class="fas fa-user-shield me-2"></i>Tilbake til Panel</a>
        <a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a>
    </div>

    <div class="content">
        <h2>Administrer Medlem-Arrangement</h2>

        <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }

    // Hent alle medlemmer og lag array
    $medlemmer = [];
    $stmt = $pdo->query("SELECT medlem_id, navn FROM medlemmer ORDER BY medlem_id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $medlemmer[$row['medlem_id']] = $row['navn'];
    }

    // Hent alle arrangementer og lag array
    $arrangementer = [];
    $stmt = $pdo->query("SELECT arrangement_id, type FROM arrangement ORDER BY arrangement_id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arrangementer[$row['arrangement_id']] = $row['type'];
    }

    $stmt = $pdo->query("SELECT * FROM medlem_arrangement ORDER BY id ASC");
    ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Medlem ID</th>
                <th>Arrangement ID</th>
                <th>Handling</th>
            </tr>

            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <form action="process_member_arrangement.php" method="POST">
                    <td><?= $row['id'] ?></td>
                    <td>
                        <select name="medlem_id">
                            <option value="">-- Velg Medlem --</option>
                            <?php foreach ($medlemmer as $id => $navn): ?>
                            <option value="<?= $id ?>" <?= $row['medlem_id'] == $id ? 'selected' : '' ?>>
                                <?= $id ?> - <?= htmlspecialchars($navn) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="arrangement_id">
                            <option value="">-- Velg Arrangement --</option>
                            <?php foreach ($arrangementer as $id => $type): ?>
                            <option value="<?= $id ?>" <?= $row['arrangement_id'] == $id ? 'selected' : '' ?>>
                                <?= $id ?> - <?= htmlspecialchars($type) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="action" value="update">Oppdater</button>
                        <button type="submit" name="action" value="delete"
                            onclick="return confirm('Slette denne koblingen?')">Slett</button>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </table>

        <br>
        <a href="add_member_arrangement.php">
            <button>Legg til ny kobling</button>
        </a>
        <br><br>
        <a href="start_side.php">
            <button>Tilbake til forsiden</button>
        </a>
    </div>
</body>

</html>