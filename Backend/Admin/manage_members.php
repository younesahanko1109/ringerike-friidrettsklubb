<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Medlemmer</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Medlemmer</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Medlemskapstype</th>
            <th>Navn</th>
            <th>E-post</th>
            <th>Telefon</th>
            <th>Passord</th>
            <th>Fødselsår</th>
            <th>Treningsgruppe</th>
            <th>Registreringsdato</th>
            <th>Status</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        // Hent medlemmer og deres treningsgruppe (hvis de har en)
        $sql = "SELECT Medlemmer.*, Treningsgrupper.kull 
                FROM Medlemmer 
                LEFT JOIN Treningsgrupper ON Medlemmer.gruppe_id = Treningsgrupper.gruppe_id 
                ORDER BY medlem_id ASC";

        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_members.php' method='POST'>
                        <td>{$row['medlem_id']}</td>
                        <td><input type='text' name='medlemskapstype' value='{$row['medlemskapstype']}' required></td>
                        <td><input type='text' name='navn' value='{$row['navn']}' required></td>
                        <td><input type='email' name='epost' value='{$row['epost']}' required></td>
                        <td><input type='text' name='telefon' value='{$row['telefon']}' required></td>
                        <td><input type='text' name='passord' value='{$row['passord']}' required></td>
                        <td><input type='number' name='fodselstall' value='{$row['fodselstall']}' required></td>
						<select name='status'>
                                <option value='ventende' " . ($row['status'] == 'ventende' ? 'selected' : '') . ">Ventende</option>
                                <option value='aktiv' " . ($row['status'] == 'aktiv' ? 'selected' : '') . ">Aktiv</option>
                                <option value='uaktiv' " . ($row['status'] == 'uaktiv' ? 'selected' : '') . ">Uaktiv</option>
                            </select>
                        </td>

                        <td>
                            <select name='gruppe_id'>
                                <option value=''>Velg treningsgruppe</option>";
                                
                                // Hent tilgjengelige treningsgrupper
                                $gruppe_sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
                                $gruppe_stmt = $pdo->query($gruppe_sql);
                                while ($gruppe = $gruppe_stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = ($row['gruppe_id'] == $gruppe['gruppe_id']) ? "selected" : "";
                                    echo "<option value='{$gruppe['gruppe_id']}' $selected>{$gruppe['kull']}</option>";
                                }
                                
            echo "          </select>
                        </td>

                        <td>{$row['registreringsdato']}</td>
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

    <br>
    <a href="add_members.php">
        <button>Legg til nytt medlem</button>
    </a>
    
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>
</html>
