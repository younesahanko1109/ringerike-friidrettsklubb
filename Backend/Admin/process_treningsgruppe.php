<?php
session_start(); // For feilmeldingshåndtering
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Hent data fra skjema
    $action = $_POST['action'];
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $kull = $_POST['kull'] ?? null;
    $treningsdager = $_POST['treningsdager'] ?? null;
    $beskrivelse = $_POST['beskrivelse'] ?? null;
    $valgte_trenere = $_POST['trenere'] ?? [];

    try {
        if ($action == "add") {
            // Legg til ny treningsgruppe
            $sql = "INSERT INTO Treningsgrupper (kull, treningsdager, beskrivelse)
                    VALUES (:kull, :treningsdager, :beskrivelse)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':kull' => $kull,
                ':treningsdager' => $treningsdager,
                ':beskrivelse' => $beskrivelse
            ]);

            // Hent ID til ny gruppe og koble trenere
            $ny_gruppe_id = $pdo->lastInsertId();

            foreach ($valgte_trenere as $trener_id) {
                $sql_rel = "INSERT INTO Trener_Gruppe (trener_id, gruppe_id)
                            VALUES (:trener_id, :gruppe_id)";
                $stmt_rel = $pdo->prepare($sql_rel);
                $stmt_rel->execute([
                    ':trener_id' => $trener_id,
                    ':gruppe_id' => $ny_gruppe_id
                ]);
            }

        } elseif ($action == "update" && $gruppe_id) {
            //  Oppdater treningsgruppe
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

            // 🔄 Oppdater trenerkoblinger
            $stmt = $pdo->prepare("DELETE FROM Trener_Gruppe WHERE gruppe_id = :gruppe_id");
            $stmt->execute([':gruppe_id' => $gruppe_id]);

            if (!empty($valgte_trenere)) {
                $stmt = $pdo->prepare("INSERT INTO Trener_Gruppe (trener_id, gruppe_id) VALUES (:trener_id, :gruppe_id)");
                foreach ($valgte_trenere as $trener_id) {
                    $stmt->execute([
                        ':trener_id' => $trener_id,
                        ':gruppe_id' => $gruppe_id
                    ]);
                }
            }

        } elseif ($action == "delete" && $gruppe_id) {
            // 🗑️ Slett gruppe og tilhørende koblinger
            $stmt = $pdo->prepare("DELETE FROM Trener_Gruppe WHERE gruppe_id = :gruppe_id");
            $stmt->execute([':gruppe_id' => $gruppe_id]);

            $stmt = $pdo->prepare("DELETE FROM Treningsgrupper WHERE gruppe_id = :gruppe_id");
            $stmt->execute([':gruppe_id' => $gruppe_id]);
        } else {
            $_SESSION['error'] = "Ugyldig eller manglende gruppe-ID.";
            header("Location: manage_treningsgrupper.php");
            exit();
        }

    } catch (Exception $e) {
        error_log("Databasefeil (treningsgrupper): " . $e->getMessage());
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_treningsgrupper.php");
        exit();
    }

    // Alt gikk bra
    header("Location: manage_treningsgrupper.php");
    exit();
}
?>
