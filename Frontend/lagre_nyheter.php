<?php
// Tar imot JSON-data via POST
$data = file_get_contents('php://input');

// Lagrer nyhetene til nyheter.json
if ($data) {
    file_put_contents('nyheter.json', $data);

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Ingen data mottatt']);
}
?>