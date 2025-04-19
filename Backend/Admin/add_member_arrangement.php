<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Legg til Medlem i Arrangement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background-color: #f8f9fa; padding: 30px; }
        form { background: #fff; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; }
        label { font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>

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
