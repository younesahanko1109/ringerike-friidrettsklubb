<?php
session_start(); // Viktig for å kunne bruke $_SESSION

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'supabase_connect.php';

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
        $supabaseKey = getenv('SUPABASE_ANON_KEY');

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

        if ($httpCode === 200) {
            $_SESSION['reset_message'] = "En e-post med tilbakestillingslenke har blitt sendt til $email.";
        } else {
            $_SESSION['reset_message'] = "Kunne ikke sende e-post. Prøv igjen senere.";
        }
    } else {
        $_SESSION['reset_message'] = "Vennligst skriv inn en gyldig e-postadresse.";
    }

    // Tilbake til login.php uansett
    header("Location: login.php");
    exit();
}
?>
