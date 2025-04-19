<?php
session_start();
require __DIR__ . '/../../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $nyhet_id = $_POST['nyhet_id'] ?? null;
    $tittel = $_POST['tittel'] ?? null;
    $innhold = $_POST['innhold'] ?? null;
    $admin_id = $_SESSION['admin_id'] ?? null;
    $bilde_url = null;

    $supabaseUrl = "https://uzaeqjubbrgyenxpjsit.supabase.co";
$supabaseKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InV6YWVxanViYnJneWVueHBqc2l0Iiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTczNjk0MDYwNiwiZXhwIjoyMDUyNTE2NjA2fQ.5qImtEmcsL6PLX4R6yYmvcsP-Me1A2tqBHe2un0saYk";


    // Bildeopplasting til Supabase Storage
    if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['bilde']['tmp_name'];
        $original_name = basename($_FILES['bilde']['name']);

        // Rens filnavnet
        $sanitized_name = preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', $original_name);
        $new_name = uniqid() . '_' . $sanitized_name;

        $file_data = file_get_contents($tmp_name);

        // Korrekt Supabase Storage URL
        $upload_url = "$supabaseUrl/storage/v1/object/nyheterbilder/$new_name?upload=1";

        $ch = curl_init($upload_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $file_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $supabaseKey",
            "apikey: $supabaseKey",
            "Content-Type: application/octet-stream",
            "Content-Length: " . strlen($file_data),
            "x-upsert: true"
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $status === 0) {
            $_SESSION['error'] = "cURL-feil: $error (status: $status)";
            header("Location: manage_nyheter.php");
            exit();
        }

        if ($status === 200 || $status === 201) {
            $bilde_url = "$supabaseUrl/storage/v1/object/public/nyheterbilder/$new_name";
        } else {
            $_SESSION['error'] = "Opplasting feilet. Supabase svarte med statuskode $status og følgende: $response";
            header("Location: manage_nyheter.php");
            exit();
        }
    }

    try {
        if ($action === "add") {
            $sql = "INSERT INTO nyheter (tittel, innhold, admin_id, bilde_url)
                    VALUES (:tittel, :innhold, :admin_id, :bilde_url)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tittel' => $tittel,
                ':innhold' => $innhold,
                ':admin_id' => $admin_id,
                ':bilde_url' => $bilde_url
            ]);
        } elseif ($action === "update" && $nyhet_id) {
            $sql = "UPDATE nyheter SET tittel = :tittel, innhold = :innhold WHERE nyhet_id = :nyhet_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tittel' => $tittel,
                ':innhold' => $innhold,
                ':nyhet_id' => $nyhet_id
            ]);
        } elseif ($action === "delete" && $nyhet_id) {
            $sql = "DELETE FROM nyheter WHERE nyhet_id = :nyhet_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nyhet_id' => $nyhet_id]);
        }

        header("Location: manage_nyheter.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Feil: " . $e->getMessage();
        header("Location: manage_nyheter.php");
        exit();
    }
}
?>
