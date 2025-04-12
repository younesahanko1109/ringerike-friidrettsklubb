<!-- Fil: Backend/Medlem/member_soknad.php -->
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Send inn søknad om medlemskap</title>
    <link rel="stylesheet" href="styles.css">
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
        <input type="text" name="navn" required>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>

        <label for="telefon">Telefon:</label>
        <input type="text" name="telefon" required>

        <label for="passord">Passord:</label>
        <input type="password" name="passord" required>

        <label for="fodselsdato">Fødselsdato:</label>
        <input type="date" name="fodselsdato" id="fodselsdato" required>
        <div id="fodselsdatoError" class="error"></div>

        <br><br>
        <button type="submit" name="action" value="add">Send søknad</button>
    </form>

    <br>
    <a href="bekreftelse.php"><button>Tilbake</button></a>
</body>
</html>