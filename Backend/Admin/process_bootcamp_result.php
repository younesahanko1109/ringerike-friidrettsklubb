<?php
session_start(); // For feilhåndtering med $_SESSION
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Hent data fra skjema
    $action = $_POST['action'];
    $resultat_b_id = $_POST['resultat_b_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $sted = $_POST['sted'] ?? null;
    $intensitet = $_POST['intensitet'] ?? null;
    $ovelse = $_POST['ovelse'] ?? null;
    $prestasjon = $_POST['prestasjon'] ?? null;

    try {
        // Hvis medlem_id er oppgitt, sjekk at det finnes i medlemmer-tabellen
        if (!empty($medlem_id)) {
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM medlemmer WHERE medlem_id = :medlem_id");
            $stmtCheck->execute([':medlem_id' => $medlem_id]);
            if ($stmtCheck->fetchColumn() == 0) {
                $_SESSION['error'] = "Medlem-ID $medlem_id finnes ikke.";
                header("Location: manage_bootcamp_result.php");
                exit();
            }
        }

        if ($action == "add") {
            // Legg til nytt resultat
            $sql = "INSERT INTO bootcampresultater (medlem_id, medlemskapstype, navn, dato, sted, intensitet, ovelse, prestasjon)
                    VALUES (:medlem_id, :medlemskapstype, :navn, :dato, :sted, :intensitet, :ovelse, :prestasjon)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => !empty($medlem_id) ? $medlem_id : null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':dato' => $dato,
                ':sted' => $sted,
                ':intensitet' => $intensitet,
                ':ovelse' => $ovelse,
                ':prestasjon' => $prestasjon
            ]);

        } elseif ($action == "update" && $resultat_b_id) {
            // Oppdater eksisterende resultat
            $sql = "UPDATE bootcampresultater 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, navn = :navn, dato = :dato, sted = :sted, 
                        intensitet = :intensitet, ovelse = :ovelse, prestasjon = :prestasjon
                    WHERE resultat_b_id = :resultat_b_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => !empty($medlem_id) ? $medlem_id : null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':dato' => $dato,
                ':sted' => $sted,
                ':intensitet' => $intensitet,
                ':ovelse' => $ovelse,
                ':prestasjon' => $prestasjon,
                ':resultat_b_id' => $resultat_b_id
            ]);

        } elseif ($action == "delete" && $resultat_b_id) {
            // 🗑️ Slett resultat
            $sql = "DELETE FROM bootcampresultater WHERE resultat_b_id = :resultat_b_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':resultat_b_id' => $resultat_b_id]);

        } else {
            $_SESSION['error'] = "Ugyldig forespørsel: Mangler eller ugyldig handling.";
            header("Location: manage_bootcamp_result.php");
            exit();
        }

    } catch (Exception $e) {
        error_log("Databasefeil (bootcampresultater): " . $e->getMessage());
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_bootcamp_result.php");
        exit();
    }

    // Alt gikk bra – redirect tilbake
    $_SESSION['success'] = "Operasjonen ble fullført.";
    header("Location: manage_bootcamp_result.php");
    exit();
}
?>
