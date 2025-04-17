<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Oversikt over Treningsgrupper</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Oversikt: Trenere per Treningsgruppe</h2>
	
	
	    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . (htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>
    <table border="1">
        <tr>
            <th>Gruppe ID</th>
            <th>Gruppenavn (kull)</th>
            <th>Trenernavn</th>
            <th>Trener Telefon</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        // Trenere i grupper
        $sql_trenere = "
            SELECT tg.gruppe_id, g.kull, t.navn, t.telefon
            FROM Trener_Gruppe tg
            JOIN Trenere t ON tg.trener_id = t.trener_id
            JOIN Treningsgrupper g ON tg.gruppe_id = g.gruppe_id
            ORDER BY tg.gruppe_id, t.navn
        ";
        $stmt_trenere = $pdo->query($sql_trenere);
        while ($row = $stmt_trenere->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['gruppe_id']}</td>
                <td>{$row['kull']}</td>
                <td>{$row['navn']}</td>
                <td>{$row['telefon']}</td>
            </tr>";
        }
        ?>
    </table>

    <h2>Oversikt: Medlemmer per Treningsgruppe</h2>
    <table border="1">
        <tr>
            <th>Gruppe ID</th>
            <th>Gruppenavn (kull)</th>
            <th>Medlemsnavn</th>
            <th>Medlem Telefon</th>
            <th>Status</th>
        </tr>

        <?php
        // Medlemmer i grupper
        $sql_medlemmer = "
            SELECT m.gruppe_id, g.kull, m.navn, m.telefon, m.status
            FROM Medlemmer m
            JOIN Treningsgrupper g ON m.gruppe_id = g.gruppe_id
            ORDER BY m.gruppe_id, m.navn
        ";
        $stmt_medlemmer = $pdo->query($sql_medlemmer);
        while ($row = $stmt_medlemmer->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['gruppe_id']}</td>
                <td>{$row['kull']}</td>
                <td>{$row['navn']}</td>
                <td>{$row['telefon']}</td>
                <td>{$row['status']}</td>
            </tr>";
        }
        ?>
    </table>

    <br>
    <a href="start_side.php"><button>Tilbake til forsiden</button></a>
</body>
</html>
