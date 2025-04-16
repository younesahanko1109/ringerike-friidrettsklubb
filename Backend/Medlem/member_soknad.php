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
<input type="text" name="navn"
       pattern="^[A-Za-zÆØÅæøå\-]+$"
       title="Navn kan ikke inneholde tall eller spesialtegn."
       required>

        <label for="epost">E-post:</label>
        <input type="email" name="epost" required>

<label for="telefon">Telefon:</label>
<input type="tel" name="telefon" pattern="[49][0-9]{7}" title="8 sifre som starter med 4 eller 9" required>


<label for="passord">Passord:</label>
<input type="password" name="passord" id="passord" 
       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" 
       title="Passordet må ha minst 8 tegn, en stor bokstav, en liten bokstav, et tall og et spesialtegn." 
       required>
<div id="message">
  <p id="letter" class="invalid">Minst én <b>liten bokstav</b></p>
  <p id="capital" class="invalid">Minst én <b>stor bokstav</b></p>
  <p id="number" class="invalid">Minst ett <b>tall</b></p>
  <p id="special" class="invalid">Minst ett <b>spesialtegn</b></p>
  <p id="length" class="invalid"><b>Minst 8 tegn</b></p>
</div>

        <label for="fodselsdato">Fødselsdato:</label>
        <input type="date" name="fodselsdato" id="fodselsdato" required>
        <div id="fodselsdatoError" class="error"></div>

        <br><br>
        <button type="submit" name="action" value="add">Send søknad</button>
    </form>

    <br>
    <a href="bekreftelse.php"><button>Tilbake</button></a>
	
		<script>
const password = document.getElementById("passord");
const message = document.getElementById("message");
const letter = document.getElementById("letter");
const capital = document.getElementById("capital");
const number = document.getElementById("number");
const special = document.getElementById("special");
const length = document.getElementById("length");

password.onfocus = () => {
  message.style.display = "block";
}

password.onblur = () => {
  message.style.display = "none";
}

password.onkeyup = () => {
  // Lowercase
  const lowerCase = /[a-z]/;
  letter.className = lowerCase.test(password.value) ? "valid" : "invalid";

  // Uppercase
  const upperCase = /[A-Z]/;
  capital.className = upperCase.test(password.value) ? "valid" : "invalid";

  // Numbers
  const numbers = /[0-9]/;
  number.className = numbers.test(password.value) ? "valid" : "invalid";

  // Special characters
  const specialChar = /[\W_]/;
  special.className = specialChar.test(password.value) ? "valid" : "invalid";

  // Length
  length.className = password.value.length >= 8 ? "valid" : "invalid";
}
</script>

</body>
</html>