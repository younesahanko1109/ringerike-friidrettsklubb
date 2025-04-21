<?php
session_start();
require __DIR__ . '/../supabase_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $arrangement_id = $_POST['arrangement_id'] ?? null;
    $trener_id = $_POST['trener_id'] ?? null;
    $navn = $_POST['navn'] ?? null;
    $dato = $_POST['dato'] ?? null;
    $tid = $_POST['tid'] ?? null;
    $sted = $_POST['sted'] ?? null;
    $type = $_POST['type'] ?? null;
    $beskrivelse = $_POST['beskrivelse'] ?? null;

    try {
        // Valider at trener_id finnes
        if (!empty($trener_id)) {
            $stmt = $pdo->prepare("SELECT trener_id FROM trenere WHERE trener_id = :trener_id");
            $stmt->execute([':trener_id' => $trener_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$result) {
                $_SESSION['error'] = "Trener-ID $trener_id finnes ikke.";
                header("Location: manage_arrangement.php");
                exit();
            }
        }

        if ($action === "add") {
            $sql = "INSERT INTO arrangement (trener_id, navn, dato, tid, sted, type, beskrivelse)
                    VALUES (:trener_id, :navn, :dato, :tid, :sted, :type, :beskrivelse)";
        } elseif ($action === "update" && $arrangement_id) {
            $sql = "UPDATE arrangement 
                    SET trener_id = :trener_id, navn = :navn, dato = :dato, tid = :tid,
                        sted = :sted, type = :type, beskrivelse = :beskrivelse
                    WHERE arrangement_id = :arrangement_id";
        } elseif ($action === "delete" && $arrangement_id) {
            $sql = "DELETE FROM arrangement WHERE arrangement_id = :arrangement_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':arrangement_id' => $arrangement_id]);
            header("Location: manage_arrangement.php");
            exit();
        }

        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $params = [
                ':trener_id' => !empty($trener_id) ? $trener_id : null,
                ':navn' => $navn,
                ':dato' => $dato,
                ':tid' => $tid,
                ':sted' => $sted,
                ':type' => $type,
                ':beskrivelse' => $beskrivelse
            ];

            if ($action === "update") {
                $params[':arrangement_id'] = $arrangement_id;
            }

            $stmt->execute($params);
            header("Location: manage_arrangement.php");
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "En feil oppstod: " . $e->getMessage();
        header("Location: manage_arrangement.php");
        exit();
    }
}
