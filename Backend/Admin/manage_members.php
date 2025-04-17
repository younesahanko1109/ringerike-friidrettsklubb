<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Medlemmer</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Medlemmer</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . nl2br(htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>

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
