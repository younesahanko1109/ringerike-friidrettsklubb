<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'supabase_connect.php';  // Inkluder Supabase-tilkobling

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY'); // Hent riktig API-nøkkel fra miljøvariabler

        $data = ["email" => $email];

        $headers = [
            "Content-Type: application/json",
            "apikey: $supabaseKey",
            "Authorization: Bearer $supabaseKey"
        ];

        $ch = curl_init("$supabaseUrl/auth/v1/recover");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $responseData = json_decode($result, true); // Konverter responsen til JSON

        if ($httpCode === 200) {
            echo "En e-post med tilbakestillingslenke har blitt sendt til $email.";
        } else {
            echo "Kunne ikke sende e-post. Feilmelding: ";
            print_r($responseData); // Vis Supabase sin feilmelding
        }
    } else {
        echo "Vennligst skriv inn en gyldig e-postadresse.";
    }
}
?>
