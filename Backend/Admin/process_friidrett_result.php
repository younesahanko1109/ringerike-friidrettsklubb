<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Ingen tilgang.');
}
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $resultat_f_id = $_POST['resultat_f_id'] ?? null;
    $medlem_id = $_POST['medlem_id'] ?? null;
    $medlemskapstype = $_POST['medlemskapstype'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $sted = $_POST['sted'] ?? null;
    $ovelse = $_POST['ovelse'] ?? null;
$distanse = isset($_POST['distanse']) && $_POST['distanse'] !== '' ? (int) $_POST['distanse'] : null;
    $startnummer = $_POST['startnummer'] ?? null;
    $resultat = $_POST['resultat'] ?? null;
    $plassering = $_POST['plassering'] ?? null;

    try {
        // Valider medlem_id hvis det er satt
        if (!empty($medlem_id)) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM medlemmer WHERE medlem_id = :medlem_id");
            $stmt->execute([':medlem_id' => $medlem_id]);
            if ($stmt->fetchColumn() == 0) {
                $_SESSION['error'] = "Medlem-ID $medlem_id finnes ikke.";
                header("Location: manage_friidrett_result.php");
                exit();
            }
        }

        if ($action == "add") {
            $sql = "INSERT INTO friidrettresultater (medlem_id, medlemskapstype, navn, dato, sted, ovelse, distanse, startnummer, resultat, plassering)
                    VALUES (:medlem_id, :medlemskapstype, :navn, :dato, :sted, :ovelse, :distanse, :startnummer, :resultat, :plassering)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => !empty($medlem_id) ? $medlem_id : null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':dato' => $dato,
                ':sted' => $sted,
                ':ovelse' => $ovelse,
                ':distanse' => $distanse,
                ':startnummer' => $startnummer,
                ':resultat' => $resultat,
                ':plassering' => $plassering
            ]);
        } elseif ($action == "update" && $resultat_f_id) {
            $sql = "UPDATE friidrettresultater 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, navn = :navn, dato = :dato, sted = :sted, 
                        ovelse = :ovelse, distanse = :distanse, startnummer = :startnummer, resultat = :resultat, plassering = :plassering 
                    WHERE resultat_f_id = :resultat_f_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => !empty($medlem_id) ? $medlem_id : null,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':dato' => $dato,
                ':sted' => $sted,
                ':ovelse' => $ovelse,
                ':distanse' => $distanse,
                ':startnummer' => $startnummer,
                ':resultat' => $resultat,
                ':plassering' => $plassering,
                ':resultat_f_id' => $resultat_f_id
            ]);
        } elseif ($action == "delete" && $resultat_f_id) {
            $sql = "DELETE FROM friidrettresultater WHERE resultat_f_id = :resultat_f_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':resultat_f_id' => $resultat_f_id]);
        } else {
            $_SESSION['error'] = "Ugyldig forespørsel.";
            header("Location: manage_friidrett_result.php");
            exit();
        }

    } catch (Exception $e) {
        error_log("Feil i process_friidrett_result.php: " . $e->getMessage());
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_friidrett_result.php");
        exit();
    }

    header("Location: manage_friidrett_result.php");
    exit();
}
?>
