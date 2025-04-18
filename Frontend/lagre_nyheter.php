<?php
// Tar inn JSON-data via POST
$data = file_get_contents('php://input');

// Lagre nyheter til nyheter.json
if ($data) {
    file_put_contents('nyheter.json', $data);
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Ingen data mottatt']);
}
?>