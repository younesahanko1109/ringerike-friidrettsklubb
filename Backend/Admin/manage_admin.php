<?php
session_start();
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8">
    <title>Administrer Administratorer</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h2>Administrer Administratorer</h2>
	
	    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red; font-weight:bold;'>" . (htmlspecialchars($_SESSION['error'])) . "</p>";
        unset($_SESSION['error']);
    }
    ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Brukernavn</th>
            <th>Passord</th>
            <th>E-post</th>
            <th>Rolle</th>
            <th>Sist innlogget</th>
            <th>Handling</th>
        </tr>

        <?php
        require __DIR__ . '/../supabase_connect.php';

        $sql = "SELECT * FROM administratorer ORDER BY admin_id ASC";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <form action='process_admin.php' method='POST'>
                        <td>{$row['admin_id']}</td>
                        <td><input type='text' name='brukernavn' value='{$row['brukernavn']}' required></td>
						<td><input type='password' name='passord' value='{$row['passord']}' required></td>
                        <td><input type='email' name='epost' value='{$row['epost']}' required></td>					
                        <td><input type='text' name='rolle' value='{$row['rolle']}' required></td>						
                        <td>{$row['sist_innlogget']}</td>
                        <td>
                            <input type='hidden' name='admin_id' value='{$row['admin_id']}'>
                            <button type='submit' name='action' value='update'>Oppdater</button>
                            <button type='submit' name='action' value='delete' onclick='return confirm(\"Er du sikker på at du vil slette denne administratoren?\")'>Slett</button>
                        </td>
                    </form>
                </tr>";
        }
        ?>
    </table>

    <br>
    <a href="add_admin.php">
        <button>Legg til ny administrator</button>
    </a>
    <br>
    <a href="start_side.php">
        <button>Tilbake til forsiden</button>
    </a>
</body>

</html>