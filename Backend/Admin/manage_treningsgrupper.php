<?php
ob_start(); // Start output buffering
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $kull = $_POST['kull'] ?? null;
    $treningsdager = $_POST['treningsdager'] ?? null;
    $beskrivelse = $_POST['beskrivelse'] ?? null;

    try {
        if ($action == "add") {
            $sql = "INSERT INTO Treningsgrupper (kull, treningsdager, beskrivelse)
                    VALUES (:kull, :treningsdager, :beskrivelse)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':kull' => $kull,
                ':treningsdager' => $treningsdager,
                ':beskrivelse' => $beskrivelse
            ]);
        } elseif ($action == "update" && $gruppe_id) {
            $sql = "UPDATE Treningsgrupper 
                    SET kull = :kull, treningsdager = :treningsdager, beskrivelse = :beskrivelse
                    WHERE gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':kull' => $kull,
                ':treningsdager' => $treningsdager,
                ':beskrivelse' => $beskrivelse,
                ':gruppe_id' => $gruppe_id
            ]);
        } elseif ($action == "delete" && $gruppe_id) {
            $sql = "DELETE FROM Treningsgrupper WHERE gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':gruppe_id' => $gruppe_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_treningsgrupper.php");
    exit();
}
?>
