<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logg Inn</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        // Funksjon for å oppdatere felt og plassholdere basert på valgt rolle
        function updateInputLabel() {
            const role = document.getElementById('role').value;
            const label = document.getElementById('label-input');
            const input = document.getElementById('email_or_username');
            const passwordInput = document.getElementById('password');

            if (role === 'admin') {
                label.textContent = 'Oppgi brukernavn';
                input.placeholder = 'Brukernavn';
                passwordInput.placeholder = 'Admin-passord';
            } else {
                label.textContent = 'Oppgi e-post';
                input.placeholder = 'E-post';
                passwordInput.placeholder = 'Medlems-passord';
            }
        }
    </script>
</head>
<body>
    <form action="process_login.php" method="POST">
    <h1>Logg Inn</h1>
    <label for="role">Velg Rolle</label>
    <select id="role" name="role" required>
        <option value="admin">Admin</option>
    </select>
    <label id="label-input" for="email_or_username">Oppgi brukernavn</label>
    <input type="text" id="email_or_username" name="email_or_username" placeholder="Brukernavn" required>
    <label for="password">Passord</label>
    <input type="password" id="password" name="password" placeholder="Admin-passord" required>
    <button type="submit">Logg Inn</button>
	</form>
</body>
</html>
