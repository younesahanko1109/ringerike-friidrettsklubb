<?php
ob_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    
    // Sjekk at handlingen er "sok" for søknad
    if ($action !== "sok") {
        header("Location: member_soknad.php");
        exit();
    }
    
    // Hent data fra POST
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $epost = $_POST['epost'] ?? null;
    $telefon = $_POST['telefon'] ?? null;
    $passord = $_POST['passord'] ?? null;
    $fodselstall = $_POST['fodselstall'] ?? null;
    
    try {
        // 1️⃣ Opprett bruker i Supabase Auth
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY'); // Henter API-nøkkelen fra miljøvariabler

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
        
        if ($httpCode === 200 && isset($responseData['id'])) {
            $auth_user_id = $responseData['id']; // UUID fra Supabase Auth
            
            // 2️⃣ Legg til bruker i Medlemmer-tabellen med status "ventende"
            $sql = "INSERT INTO Medlemmer 
                    (gruppe_id, medlemskapstype, navn, epost, telefon, passord, fodselstall, auth_user_id, status)
                    VALUES (:gruppe_id, :medlemskapstype, :navn, :epost, :telefon, :passord, :fodselstall, :auth_user_id, :status)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':gruppe_id' => $gruppe_id ?: null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':epost' => $epost,
                ':telefon' => $telefon,
                ':passord' => password_hash($passord, PASSWORD_DEFAULT),
                ':fodselstall' => $fodselstall,
                ':auth_user_id' => $auth_user_id,
                ':status' => 'ventende'
            ]);
            
            // Debug: Sjekk for databasefeil (fjern eller kommenter ut i produksjon)
            $error = $stmt->errorInfo();
            if ($error[0] !== '00000') {
                echo "Databasefeil ved innsetting: " . $error[2];
                exit();
            }
            
            // Alt gikk bra – redirect til bekreftelsessiden
            ob_end_clean();
            header("Location: bekreftelse.php");
            exit();
        } else {
            echo "Feil: Kunne ikke opprette bruker i Supabase Auth.";
            if (isset($responseData['message'])) {
                echo " Melding fra Supabase: " . $responseData['message'];
            }
            exit();
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        echo "Unntak: " . $e->getMessage();
        exit();
    }
}
?>
