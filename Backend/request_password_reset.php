<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';

    if (!empty($email)) {
        $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.coo";
        $supabaseKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InV6YWVxanViYnJneWVueHBqc2l0Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3MzY5NDA2MDYsImV4cCI6MjA1MjUxNjYwNn0.Y0mLJ6GQLxXDPdpCXre8HfFZLH5Uly8O3KaYIZUiMp8";

        $data = ["email" => $email];

        $options = [
            'http' => [
                'header'  => "Content-Type: application/json\r\napikey: $supabaseKey\r\nAuthorization: Bearer $supabaseKey",
                'method'  => 'POST',
                'content' => json_encode($data),
            ],
        ];

        $context  = stream_context_create($options);
        $result = file_get_contents("$supabaseUrl/auth/v1/recover", false, $context);

        if ($result === FALSE) {
            echo "Kunne ikke sende tilbakestillings-e-post.";
        } else {
            echo "En e-post med tilbakestillingslenke har blitt sendt.";
        }
    } else {
        echo "Vennligst skriv inn en gyldig e-postadresse.";
    }
}
?>
