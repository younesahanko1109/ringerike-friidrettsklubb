<?php
ob_start(); // Start output buffering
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
    $distanse = $_POST['distanse'] ?? null;
    $startnummer = $_POST['startnummer'] ?? null;
    $resultat = $_POST['resultat'] ?? null;
    $plassering = $_POST['plassering'] ?? null;

    try {
        if ($action == "add") {
            // Legg til nytt resultat
            $sql = "INSERT INTO friidrettresultater (medlem_id, medlemskapstype, navn, dato, sted, ovelse, distanse, startnummer, resultat, plassering)
                    VALUES (:medlem_id, :medlemskapstype, :navn, :dato, :sted, :ovelse, :distanse, :startnummer, :resultat, :plassering)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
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
            // Oppdater resultat
            $sql = "UPDATE friidrettresultater 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, navn = :navn, dato = :dato, sted = :sted, 
                        ovelse = :ovelse, distanse = :distanse, startnummer = :startnummer, 
                        resultat = :resultat, plassering = :plassering 
                    WHERE resultat_f_id = :resultat_f_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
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
            // Slett resultat
            $sql = "DELETE FROM friidrettresultater WHERE resultat_f_id = :resultat_f_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':resultat_f_id' => $resultat_f_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean(); // Tøm output buffer før omdirigering
    header("Location: manage_friidrett_result.php");
    exit();
}
?>
