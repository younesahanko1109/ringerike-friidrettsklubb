<?php
session_start();
require '../../supabase_connect.php';


if (!isset($_SESSION['admin_id'])) {
    die("Du må være logget inn som admin.");
}

$tittel = $_POST['tittel'];
$innhold = $_POST['innhold'];
$admin_id = $_SESSION['admin_id'];
$bilde_url = null;

// Håndter bildeopplasting (lagres lokalt – du kan oppdatere til Supabase Storage senere)
if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['bilde']['tmp_name'];
    $filename = uniqid() . "_" . basename($_FILES['bilde']['name']);
    $upload_dir = '../Frontend/uploads/';
    $dest_path = $upload_dir . $filename;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    move_uploaded_file($tmp_name, $dest_path);
    $bilde_url = 'Frontend/uploads/' . $filename;
}

// Sett inn nyheten i databasen
$data = [
    'tittel' => $tittel,
    'innhold' => $innhold,
    'bilde_url' => $bilde_url,
    'admin_id' => $admin_id
];

$response = $supabase->from('Nyheter')->insert([$data])->execute();

if ($response->error) {
    echo "Feil ved lagring av nyhet: " . $response->error->message;
} else {
    header("Location: ../Admin/manage_nyheter.php");
    exit();
}
?>
