<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Administrer Betalinger</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Administrer Betalinger</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }
    ?>


    <table border="1">
        <tr>
            <th>ID</th>
            <th>Medlem ID</th>
            <th>Medlemskapstype</th>
            <th>Beløp</th>
            <th>Betalingsfrist</th>
            <th>Status</th>
            <th>Kontonummer</th>
            <th>KID nr</th>
            <th>Fakturadato</th>
            <th>Handling</th>
        </tr>

    <?php
    require __DIR__ . '/../supabase_connect.php';

    $sql = "SELECT * FROM betalinger ORDER BY betaling_id ASC";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
                <form action='process_payment.php' method='POST'>
                    <td>{$row['betaling_id']}</td>
                    <td><input type='number' name='medlem_id' value='{$row['medlem_id']}' readonly></td>
                    <td><input type='text' name='medlemskapstype' value='{$row['medlemskapstype']}' readonly></td>
                    <td><input type='number' step='0.01' name='belop' value='{$row['belop']}' required></td>
                    <td><input type='date' name='betalingsfrist' value='{$row['betalingsfrist']}' required></td>                       
                    <td>
                        <select name='status'>
                            <option value='ventende' " . ($row['status'] == 'ventende' ? 'selected' : '') . ">Ventende</option>
                            <option value='betalt' " . ($row['status'] == 'betalt' ? 'selected' : '') . ">Betalt</option>
                            <option value='avbrutt' " . ($row['status'] == 'avbrutt' ? 'selected' : '') . ">Avbrutt</option>
                        </select>
                    </td>
                    <td><input type='text' name='kontonummer' value='{$row['kontonummer']}'
                               pattern='^[0-9.]+$'
                               inputmode='numeric'
                               title='Kontonummer kan kun inneholde tall og punktum.'
                               required></td>

                    <td><input type='text' name='kid_nr' value='{$row['kid_nr']}'
                               pattern='^[0-9.]+$'
                               inputmode='numeric'
                               title='KID-nummer kan kun inneholde tall og punktum.'
                               required></td>

                    <td>{$row['fakturadato']}</td>
                    <td>
                        <input type='hidden' name='betaling_id' value='{$row['betaling_id']}'>
                        <button type='submit' name='action' value='update'>Oppdater</button>
                        <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne betalingen?\")'>Slett</button>
                    </td>
                </form>
            </tr>";
    }
    ?>
    </table>

    <br>
    <a href="add_payment.php">
        <button>Legg til ny betaling</button>
    </a>
    
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>    
</body>
</html>
