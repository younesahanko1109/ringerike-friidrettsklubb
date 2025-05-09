<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Administrer Trenere i Treningsgrupper</title>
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
        <a href="manage_medlem_soknad.php"><i class="fas fa-user-shield me-2"></i>Se forespørsler for medlemskap</a>
        <a href="add_friidrett_result.php"><i class="fas fa-running me-2"></i>Legg til friidrett Resultat</a>
        <a href="add_bootcamp_result.php"><i class="fas fa-dumbbell me-2"></i>Legg til Bootcamp Resultat</a>
        <a href="add_payment.php"><i class="fas fa-credit-card me-2"></i>Legg til Betaling</a>
        <a href="add_trener.php"><i class="fas fa-user-tie me-2"></i>Legg til Trener</a>
        <a href="add_admin.php"><i class="fas fa-user-shield me-2"></i>Legg til Admin</a>
        <a href="start_side.php"><i class="fas fa-user-shield me-2"></i>Tilbake til Panel</a>
        <a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a>
    </div>

    <div class="content">
        <h2>Administrer Trenere i Treningsgrupper</h2>

        <?php
    // Vis feilmelding hvis den er satt i session
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']); // Fjern meldingen etter at den er vist
    }
    ?>

        <table border="1">
            <tr>
                <th>Trener ID</th>
                <th>Trener Navn</th>
                <th>Gruppe ID</th>
                <th>Kull (Gruppenavn)</th>
                <th>Handling</th>
            </tr>


            <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT Trener_Gruppe.trener_id, Trenere.navn AS trener_navn, 
                       Trener_Gruppe.gruppe_id, Treningsgrupper.kull AS gruppe_kull
                FROM Trener_Gruppe
                JOIN Trenere ON Trener_Gruppe.trener_id = Trenere.trener_id
                JOIN Treningsgrupper ON Trener_Gruppe.gruppe_id = Treningsgrupper.gruppe_id
                ORDER BY Trener_Gruppe.trener_id ASC";

        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_trener_gruppe.php' method='POST'>
                        <td>{$row['trener_id']}</td>
                        <td>{$row['trener_navn']}</td>

                        <td>
                            <select name='ny_gruppe_id' required>
                                <option value=''>Velg ny gruppe</option>";

                                // Hent alle treningsgrupper
                                $gruppe_sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
                                $gruppe_stmt = $pdo->query($gruppe_sql);
                                while ($gruppe = $gruppe_stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = ($row['gruppe_id'] == $gruppe['gruppe_id']) ? "selected" : "";
                                    echo "<option value='{$gruppe['gruppe_id']}' $selected>{$gruppe['gruppe_id']} - {$gruppe['kull']}</option>";
                                }

            echo "          </select>
                        </td>

                        <td>{$row['gruppe_kull']}</td>

                        <td>
                            <input type='hidden' name='trener_id' value='{$row['trener_id']}'>
                            <input type='hidden' name='gruppe_id' value='{$row['gruppe_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil fjerne treneren fra gruppen?\")'>Fjern</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
        </table>

        <br>
        <a href="add_trener_gruppe.php">
            <button>Legg til trener i treningsgruppe</button>
        </a>

        <br>
        <a href="start_side.php">
            <button>Tilbake til forsiden</button>
        </a>

    </div>
</body>

</html>