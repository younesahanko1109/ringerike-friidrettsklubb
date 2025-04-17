<?php
session_start(); // For å kunne sende feilmeldinger via $_SESSION
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Hent data fra skjema
    $action = $_POST['action'];
    $trener_id = $_POST['trener_id'] ?? null;
    $gruppe_id = $_POST['gruppe_id'] ?? null;
    $ny_gruppe_id = $_POST['ny_gruppe_id'] ?? null; // Brukes for oppdatering

    try {
        if ($action == "add" && $trener_id && $gruppe_id) {
            // Legg til trener i en treningsgruppe
            $sql = "INSERT INTO Trener_Gruppe (trener_id, gruppe_id) VALUES (:trener_id, :gruppe_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);

        } elseif ($action == "update" && $trener_id && $gruppe_id && $ny_gruppe_id) {
            // Oppdater trenerens kobling til ny gruppe
            $sql = "UPDATE Trener_Gruppe 
                    SET gruppe_id = :ny_gruppe_id 
                    WHERE trener_id = :trener_id AND gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':ny_gruppe_id' => $ny_gruppe_id,
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);

        } elseif ($action == "delete" && $trener_id && $gruppe_id) {
            //Fjern trener fra treningsgruppe
            $sql = "DELETE FROM Trener_Gruppe WHERE trener_id = :trener_id AND gruppe_id = :gruppe_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':trener_id' => $trener_id,
                ':gruppe_id' => $gruppe_id
            ]);

        } else {
            // Hvis noe mangler i dataene
            $_SESSION['error'] = "Ugyldig forespørsel: Manglende verdier for trener- eller gruppe-ID.";
            header("Location: manage_trener_gruppe.php");
            exit();
        }

    } catch (Exception $e) {
        // Logg og vis feilmelding
        error_log("Databasefeil (trener_gruppe): " . $e->getMessage());
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_trener_gruppe.php");
        exit();
    }

    //Alt gikk bra, send bruker tilbake
    header("Location: manage_trener_gruppe.php");
    exit();
}
?>
