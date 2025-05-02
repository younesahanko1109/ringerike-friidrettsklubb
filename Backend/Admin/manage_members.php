<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Administrer Medlemmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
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
        margin-left: 250px;
        width: calc(100% - 250px);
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

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .table-wrapper table {
        width: 100%;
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
        width: 100%;
        padding: 6px;
        margin-top: 4px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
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

    /* Mobil (under 768px) */
    @media (max-width: 767px) {
        .table-wrapper table {
            min-width: 900px;
            /* Bare på mobil */
        }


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
            min-width: unset;
            max-width: 100%;
        }

        table {
            display: block;
            width: 100%;
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        th,
        td {
            font-size: 13px;
            padding: 8px 10px;
        }

        button {
            width: 100%;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .content h2 {
            font-size: 20px;
        }

        td:last-child {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
        .sidebar {
            display: block;
            width: 220px;
            position: fixed;
            height: 100vh;
        }

        .content {
            margin-left: 240px;
            width: calc(100% - 240px);
            padding: 15px;
        }

        form {
            width: 100%;
            max-width: 100%;
        }

        table {
            display: block;
            width: 100%;
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        th,
        td {
            font-size: 14px;
            padding: 10px 12px;
        }

        td:last-child {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        button {
            width: 100%;
            font-size: 15px;
        }

        .content h2 {
            font-size: 22px;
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
        <h2>Administrer Medlemmer</h2>

        <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . (htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>
        <div class="table-wrapper">
            <table border="1">
                <tr>
                    <th>ID</th>
                    <th>Medlemskapstype</th>
                    <th>Navn</th>
                    <th>E-post</th>
                    <th>Telefon</th>
                    <th>Passord</th>
                    <th>Fødselsdato</th>
                    <th>Treningsgruppe</th>
                    <th>Registreringsdato</th>
                    <th>Status</th>
                    <th>Handling</th>
                </tr>

                <?php
        require __DIR__ . '/../supabase_connect.php';

        // 🔍 Hent KUN medlemmer med status 'aktiv'
        $sql = "SELECT Medlemmer.*, Treningsgrupper.kull 
                FROM Medlemmer 
                LEFT JOIN Treningsgrupper ON Medlemmer.gruppe_id = Treningsgrupper.gruppe_id 
                WHERE Medlemmer.status = 'aktiv'
                ORDER BY medlem_id ASC";

        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Sørg for at fødselsdato vises i formatet YYYY-MM-DD
            $fodselsdato = htmlspecialchars($row['fodselsdato']);

            echo "<tr>
                <form action='process_members.php' method='POST'>
                    <td>{$row['medlem_id']}</td>
                    <td>
    <select name='medlemskapstype' required>
        <option value='Friidrett' " . ($row['medlemskapstype'] == 'Friidrett' ? 'selected' : '') . ">Friidrett</option>
        <option value='Bootcamp' " . ($row['medlemskapstype'] == 'Bootcamp' ? 'selected' : '') . ">Bootcamp</option>
        <option value='Kombinasjon' " . ($row['medlemskapstype'] == 'Kombinasjon' ? 'selected' : '') . ">Kombinasjon</option>
    </select>
</td>

                    <td><input type='text' name='navn' value='{$row['navn']}'
                               pattern='^[A-Za-zÆØÅæøå\s\-]+$'
                               title='Navn kan ikke inneholde tall eller spesialtegn' required></td>
                    <td><input type='email' name='epost' value='{$row['epost']}' required></td>
                    <td><input type='tel' name='telefon' value='{$row['telefon']}'
                               pattern='[49][0-9]{7}'
                               title='8 sifre som starter med 4 eller 9' required></td>
                    <td><input type='password' name='passord' value='{$row['passord']}'
                               pattern='(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}'
                               title='Passordet må ha minst 8 tegn, en stor bokstav, en liten bokstav, et tall og et spesialtegn.' required></td>
                    <td><input type='date' name='fodselsdato' value='$fodselsdato' required></td>
                    
                    <td>
                        <select name='gruppe_id'>
                            <option value=''>Velg treningsgruppe</option>";
                            $gruppe_sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
                            $gruppe_stmt = $pdo->query($gruppe_sql);
                            while ($gruppe = $gruppe_stmt->fetch(PDO::FETCH_ASSOC)) {
                                $selected = ($row['gruppe_id'] == $gruppe['gruppe_id']) ? "selected" : "";
                                echo "<option value='{$gruppe['gruppe_id']}' $selected>{$gruppe['kull']}</option>";
                            }
            echo "</select>
                    </td>

                    <td>{$row['registreringsdato']}</td>

                    <td>
                        <select name='status'>
                            <option value='ventende' " . ($row['status'] == 'ventende' ? 'selected' : '') . ">Ventende</option>
                            <option value='aktiv' " . ($row['status'] == 'aktiv' ? 'selected' : '') . ">Aktiv</option>
                            <option value='uaktiv' " . ($row['status'] == 'uaktiv' ? 'selected' : '') . ">Uaktiv</option>
                        </select>
                    </td>

                    <td>
                        <input type='hidden' name='medlem_id' value='{$row['medlem_id']}'>
                        <button type='submit' name='action' value='update'>Oppdater</button>
                        <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette dette medlemmet?\")'>Slett</button>
                    </td>
                </form>
            </tr>";
        }
        ?>
            </table>
        </div>

        <br>
        <a href="add_members.php">
            <button>Legg til nytt medlem</button>
        </a>

        <br>
        <a href="start_side.php">
            <button>Tilbake til forsiden</button>
        </a>
    </div>
</body>

</html>