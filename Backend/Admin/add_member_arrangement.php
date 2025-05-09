<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem i Arrangement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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


    <h2 class="text-center mb-4">Legg til Medlem i Arrangement</h2>

    <form action="process_member_arrangement.php" method="POST">
        <input type="hidden" name="action" value="add">

        <!-- Medlem -->
        <label for="medlem_id">Velg Medlem:</label>
        <select name="medlem_id" id="medlem_id" class="form-select" required>
            <option value="">-- Velg Medlem --</option>
            <?php
    require __DIR__ . '/../supabase_connect.php';
    $stmt = $pdo->query("SELECT medlem_id, navn, gruppe_id FROM medlemmer");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<option value='{$row['medlem_id']}' 
                     data-navn='{$row['navn']}' 
                     data-gruppe='{$row['gruppe_id']}'>
                     {$row['medlem_id']} - {$row['navn']} (Gruppe {$row['gruppe_id']})
              </option>";
    }
    ?>
        </select>


        <label for="navn">Navn:</label>
        <input type="text" id="navn" class="form-control" readonly>

        <label for="gruppe_id">Gruppe ID:</label>
        <input type="text" id="gruppe_id" class="form-control" readonly>

        <!-- Arrangement -->
        <label for="arrangement_id">Velg Arrangement:</label>
        <select name="arrangement_id" id="arrangement_id" class="form-select" required>
            <option value="">-- Velg Arrangement --</option>
            <?php
        $stmt = $pdo->query("SELECT arrangement_id, type FROM arrangement");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='{$row['arrangement_id']}' 
                         data-type='{$row['type']}'>
                         {$row['arrangement_id']} - {$row['type']}
                  </option>";
        }
        ?>
        </select>

        <label for="arrangement_type">Type:</label>
        <input type="text" id="arrangement_type" class="form-control" readonly>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary mt-4">Legg til i Arrangement</button>
        <button type="button" class="btn btn-primary" onclick="window.location.href='manage_member_arrangement.php'">
            Administrer Resultater
        </button>
    </form>

    <script>
    // Fyll ut navn og gruppe_id når medlem velges
    document.getElementById("medlem_id").addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById("navn").value = selected.getAttribute("data-navn") || "";
        document.getElementById("gruppe_id").value = selected.getAttribute("data-gruppe") || "";
    });

    // Fyll ut type når arrangement velges
    document.getElementById("arrangement_id").addEventListener("change", function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById("arrangement_type").value = selected.getAttribute("data-type") || "";
    });
    </script>

</body>

</html>