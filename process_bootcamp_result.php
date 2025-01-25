<?php
ob_start(); // Start output buffering
require 'supabase_connect.php';

// Hent gyldige medlemmer
try {
    $medlemmer_sql = "SELECT medlem_id, navn FROM Medlemmer";
    $medlemmer_stmt = $pdo->query($medlemmer_sql);
    $medlemmer = $medlemmer_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Feil under henting av medlemmer: " . $e->getMessage());
    $medlemmer = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        if ($action == "add") {
            $sql = "INSERT INTO bootcampresultater (medlem_id, medlemskapstype, navn, dato, sted, intensitet, ovelse, prestasjon)
                    VALUES (:medlem_id, :medlemskapstype, :navn, :dato, :sted, :intensitet, :ovelse, :prestasjon)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
                ':medlemskapstype' => $medlemskapstype,
                ':navn' => $navn,
                ':dato' => $dato,
                ':sted' => $sted,
                ':intensitet' => $intensitet,
                ':ovelse' => $ovelse,
                ':prestasjon' => $prestasjon
            ]);
        } elseif ($action == "update" && $resultat_b_id) {
            $sql = "UPDATE bootcampresultater 
                    SET medlem_id = :medlem_id, medlemskapstype = :medlemskapstype, navn = :navn, dato = :dato, sted = :sted, 
                        intensitet = :intensitet, ovelse = :ovelse, prestasjon = :prestasjon
                    WHERE resultat_b_id = :resultat_b_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':medlem_id' => $medlem_id,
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
            $sql = "DELETE FROM bootcampresultater WHERE resultat_b_id = :resultat_b_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':resultat_b_id' => $resultat_b_id]);
        }
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
    }

    ob_end_clean();
    header("Location: manage_bootcamp_result.php");
    exit();
}
?>

<label for="medlem_id">Medlem ID:</label>
<select name="medlem_id" id="medlem_id" required>
    <option value="">Velg medlemID</option>
    <?php foreach ($medlemmer as $medlem): ?>
        <option value="<?= htmlspecialchars($medlem['medlem_id']) ?>">
            <?= htmlspecialchars($medlem['medlem_id'] . " - " . $medlem['navn']) ?>
        </option>
    <?php endforeach; ?>
</select>
