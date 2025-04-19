<?php
session_start(); // Start session for å kunne sende feilmeldinger via $_SESSION
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Hent innsendte verdier
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $spesialitet = $_POST['spesialitet'] ?? null;
    $erfaring = $_POST['erfaring'] ?? null;
    $passord = $_POST['passord'] ?? null;

    try {
        if ($action == "add") {
            // Opprett bruker i Supabase Auth
			//definer Supabase-URL og hent API-nøkkelen
            $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
            $supabaseKey = getenv('SUPABASE_ANON_KEY');

	        //Array med brukerens e-post og passord
            $authData = [
                "email" => $epost,
                "password" => $passord
            ];

            $headers = [
                "Content-Type: application/json",
                "apikey: $supabaseKey",
                "Authorization: Bearer $supabaseKey"
            ];
			
			// Start en cURL-forespørsel mot supabase sitt signup endepunkt
            $ch = curl_init("$supabaseUrl/auth/v1/signup");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			
			// Vi bruker POST
            curl_setopt($ch, CURLOPT_POST, true);
			// Gjør dataen om til JSON og send
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($authData));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

			// Gjør om JSON responsen til php
            $responseData = json_decode($response, true);

            if ($curlError) {
                $_SESSION['error'] = "cURL-feil ved Supabase-kall: $curlError";
                header("Location: manage_trenere.php");
                exit();
            }

            if (!$responseData) {
                $_SESSION['error'] = "Kunne ikke tolke JSON-respons fra Supabase: $response";
                header("Location: manage_trenere.php");
                exit();
            }

            if ($httpCode !== 200 || !isset($responseData['id'])) {
                $_SESSION['error'] = "Feil ved oppretting av Supabase-bruker. HTTP-kode: $httpCode\n" .
                                     "Respons: " . print_r($responseData, true);
                header("Location: manage_trenere.php");
                exit();
            }


			// Alt gikk bra – hent Supabase sin bruker-ID som skal lagres i databasen
            $auth_user_id = $responseData['id'];

            // Legg til trener i databasen
            $sql = "INSERT INTO Trenere (navn, epost, telefon, spesialitet, erfaring, passord, auth_user_id) 
                    VALUES (:navn, :epost, :telefon, :spesialitet, :erfaring, :passord, :auth_user_id)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':auth_user_id' => $auth_user_id
            ]);

        } elseif ($action == "update" && $trener_id) {
            // Oppdater eksisterende trener
            $sql = "UPDATE Trenere 
                    SET navn = :navn, epost = :epost, telefon = :telefon, spesialitet = :spesialitet, erfaring = :erfaring, passord = :passord 
                    WHERE trener_id = :trener_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':spesialitet' => $spesialitet,
                ':erfaring' => $erfaring,
                ':passord' => $passord,
                ':trener_id' => $trener_id
            ]);

        } elseif ($action == "delete" && $trener_id) {
            // Hent auth_user_id for å slette fra Supabase Auth
            $get_sql = "SELECT auth_user_id FROM Trenere WHERE trener_id = :trener_id";
            $get_stmt = $pdo->prepare($get_sql);
            $get_stmt->execute([':trener_id' => $trener_id]);
            $auth_user = $get_stmt->fetch(PDO::FETCH_ASSOC);

            if ($auth_user && isset($auth_user['auth_user_id'])) {
                $auth_user_id = $auth_user['auth_user_id'];
                $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
                $supabaseServiceKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

                if (!$supabaseServiceKey) {
                    $_SESSION['error'] = "SUPABASE_SERVICE_ROLE_KEY mangler!";
                    header("Location: manage_trenere.php");
                    exit();
                }

                $headers = [
                    "Content-Type: application/json",
                    "apikey: $supabaseServiceKey",
                    "Authorization: Bearer $supabaseServiceKey"
                ];

                $ch = curl_init("$supabaseUrl/auth/v1/admin/users/$auth_user_id");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

				if ($httpCode !== 204 && $httpCode !== 200) {
					$_SESSION['error'] = "Supabase AUTH-bruker ble ikke slettet (HTTP $httpCode)";
				}

            }

            // Sltt trener fra lokal database
            $sql = "DELETE FROM Trenere WHERE trener_id = :trener_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':trener_id' => $trener_id]);
        }

    } catch (Exception $e) {
        // Ved feil ved å sendet feilmelding til frontend
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_trenere.php");
        exit();
    }

    //Alt gikk bra – send bruker tilbake
    header("Location: manage_trenere.php");
    exit();
}
?>
