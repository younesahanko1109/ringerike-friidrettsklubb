<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Søknad om Medlemskap</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .error {
            color: red;
            margin-top: 5px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <h2>Søknad om medlemskap</h2>
    <form id="medlemForm" action="process_soknad.php" method="POST">
        <label for="medlemskapstype">Medlemskapstype:</label>
        <select name="medlemskapstype" required>
            <option value="">Velg medlemskapstype</option>
            <option value="Friidrett">Friidrett</option>
            <option value="Bootcamp">Bootcamp</option>
            <option value="Kombinasjon">Kombinasjon</option>
        </select>

        <label for="navn">Navn:</label>
        <input type="text" name="navn" id="navn" required>
        <div id="navnError" class="error"></div>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" id="epost" required>
        <div id="epostError" class="error"></div>

        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" id="telefon" required>
        <div id="telefonError" class="error"></div>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <label for="fodselstall">Fødselsår:</label>
        <input type="text" name="fodselstall" id="fodselstall" required>
        <div id="fodselstallError" class="error"></div>

        <label for="gruppe_id">Treningsgruppe:</label>
        <select name="gruppe_id">
            <option value="">Velg treningsgruppe</option>
            <?php
            // Henter treningsgrupper fra databasen – supabase_connect.php ligger én mappe opp.
            require __DIR__ . '/../supabase_connect.php';
            $sql = "SELECT gruppe_id, kull FROM Treningsgrupper ORDER BY gruppe_id ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['gruppe_id']}'>{$row['gruppe_id']} - {$row['kull']}</option>";
            }
            ?>
        </select>
		        <label for="status">Status:</label>
        <select name="status">
            <option value="ventende">Ventende</option>
            <option value="fullført">Fullført</option>
            <option value="avbrutt">Avbrutt</option>
        </select>

        <br><br>
        <!-- Bruker value "sok" for å matche prosesseringen -->
        <button type="submit" name="action" value="add">Send forespørsel om medlemskap</button>
    </form>

    <br>
    <a href="index.php">
        <button>Tilbake til hjemmeside</button>
    </a>

    <script>
        // Enkel klientvalidering – vis alert ved feil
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
