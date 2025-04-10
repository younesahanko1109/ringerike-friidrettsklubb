<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Legg til Medlem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
    form select,
    form textarea {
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

    .error {
        color: red;
        font-size: 0.9em;
        margin-top: 4px;
        text-align: left;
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
        <a href="add_friidrett_result.php"><i class="fas fa-running me-2"></i>Legg til friidrett Resultat</a>
        <a href="add_bootcamp_result.php"><i class="fas fa-dumbbell me-2"></i>Legg til Bootcamp Resultat</a>
        <a href="add_payment.php"><i class="fas fa-credit-card me-2"></i>Legg til Betaling</a>
        <a href="add_trener.php"><i class="fas fa-user-tie me-2"></i>Legg til Trener</a>
        <a href="add_training_session.php"><i class="fas fa-calendar-check me-2"></i>Legg til Treningsøkter</a>
        <a href="admin.php"><i class="fas fa-user-shield me-2"></i>Legg til Admin</a>
        <a href="start_side.php"><i class="fas fa-user-shield me-2"></i>Tilbake til panel</a>
        <a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a>
    </div>

    <div class="content">
        <h2>Legg til nytt medlem</h2>
        <form id="medlemForm" action="process_members.php" method="POST">
            <label for="medlemskapstype">Medlemskapstype:</label>
            <select name="medlemskapstype" class="form-control" required>
                <option value="">Velg medlemskapstype</option>
                <option value="Friidrett">Friidrett</option>
                <option value="Bootcamp">Bootcamp</option>
                <option value="Kombinasjon">Kombinasjon</option>
            </select>

            <label for="navn">Navn:</label>
            <input type="text" name="navn" id="navn" required />
            <div id="navnError" class="error"></div>

            <label for="epost">E-post:</label>
            <input type="email" name="epost" id="epost" required />
            <div id="epostError" class="error"></div>

            <label for="telefon">Telefon:</label>
            <input type="text" name="telefon" id="telefon" required />
            <div id="telefonError" class="error"></div>

            <label for="passord">Passord:</label>
            <input type="password" name="passord" required />

            <label for="fodselstall">Fødselsår:</label>
            <input type="text" name="fodselstall" id="fodselstall" required />
            <div id="fodselstallError" class="error"></div>

            <label for="gruppe_id">Treningsgruppe:</label>
            <select name="gruppe_id" class="form-control">
                <option value="">Velg treningsgruppe</option>
                <?php
          require __DIR__ . '/../supabase_connect.php';
          $sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
          $stmt = $pdo->query($sql);
          while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
              echo "<option value='{$row['gruppe_id']}'>{$row['gruppe_id']} - {$row['kull']}</option>";
          }
          ?>
            </select>

            <div class="text-center mt-4">
                <button type="submit" name="action" value="add" class="btn btn-primary me-2">
                    Legg til medlem
                </button>
                <button class="btn btn-primary me-2">
                    <a href="manage_members.php"></a>
                    Administrer medlemmer
                </button>
            </div>
        </form>


    </div>

    <script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const navn = document.querySelector("[name='navn']").value;
        const epost = document.querySelector("[name='epost']").value;
        const telefon = document.querySelector("[name='telefon']").value;
        const fodselstall = document.querySelector("[name='fodselstall']").value;

        let feilmelding = "";

        if (/\d/.test(navn)) {
            feilmelding += "Navn kan ikke inneholde tall.\n";
        }
        if (!epost.includes("@")) {
            feilmelding += "E-post må inneholde @.\n";
        }
        if (!/^\d+$/.test(telefon)) {
            feilmelding += "Telefon kan kun inneholde tall.\n";
        }
        if (!/^\d{4}$/.test(fodselstall)) {
            feilmelding += "Fødselsår må være nøyaktig 4 sifre.\n";
        }

        if (feilmelding) {
            alert(feilmelding);
            e.preventDefault();
        }
    });
    </script>
</body>

</html>