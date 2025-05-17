<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselsdato = $_POST['fodselsdato'] ?? null;

    try {
        // Valider fødselsdato-format (YYYY-MM-DD)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fodselsdato)) {
            throw new Exception("Fødselsdato må være i formatet YYYY-MM-DD.");
        }
		
        if ($action === "add") {
            // Supabase Auth-registrering
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY');

            $authData = [
                "email" => $epost,
                "password" => $passord
            ];

            $headers = [
                "Content-Type: application/json",
                "apikey: $supabaseKey",
                "Authorization: Bearer $supabaseKey"
            ];

            $ch = curl_init("$supabaseUrl/auth/v1/signup");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $responseData = json_decode($response, true);

            // Hvis signup feiler:
            if ($httpCode !== 200 || !isset($responseData['id'])) {
                // Duplikat‐epost eller ugyldig:
                if (isset($responseData['error_code']) &&
                    in_array($responseData['error_code'], ['duplicate_user','email_address_invalid'])
                ) {
                    echo "<script>
                            alert('Det finnes allerede en bruker med denne e-posten.');
                            window.location.href = 'member_soknad.php';
                          </script>";
                    exit();
                }

                // Annen feil:
                echo "<script>
                        alert('Ukjent feil ved registrering. Vennligst prøv igjen senere.');
                        window.location.href = 'member_soknad.php';
                      </script>";
                exit();
            }

            // Success: vi har fått en ny bruker‐ID
            $auth_user_id = $responseData['id'];

            // Sett status til "ventende" og gruppe_id til NULL
            $sql = "INSERT INTO Medlemmer 
                    (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselsdato, auth_user_id, status) 
                    VALUES (NULL, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselsdato, :auth_user_id, 'ventende')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlemskapstype' => $medlemskapstype,
                ':navn'            => $navn,
                ':epost'           => $epost,
                ':telefon'         => $telefon,
                ':passord'         => password_hash($passord, PASSWORD_DEFAULT),
                ':fodselsdato'     => $fodselsdato,
                ':auth_user_id'    => $auth_user_id
            ]);

            // Ferdig – gå til bekreftelse
            ob_end_clean();
            header("Location: bekreftelse.php");
            exit();
        }

    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        echo "<script>
                alert('En feil oppstod. Vennligst prøv igjen senere.');
                window.location.href = 'member_soknad.php';
              </script>";
        exit();
    }
}
?>
