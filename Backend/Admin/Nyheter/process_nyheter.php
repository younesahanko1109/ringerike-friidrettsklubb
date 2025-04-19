<?php
session_start();
require __DIR__ . '/../../supabase_connect.php';

if (!isset($_SESSION['admin_id'])) {
    $_SESSION['error'] = "Du må være logget inn som administrator for å bruke denne funksjonen.";
    header("Location: ../../Admin/login.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $nyhet_id = $_POST['nyhet_id'] ?? null;
    $tittel = $_POST['tittel'] ?? null;
    $innhold = $_POST['innhold'] ?? null;
    $admin_id = $_SESSION['admin_id'];

    try {
        if ($action === "add") {
            $sql = "INSERT INTO Nyheter (tittel, innhold, admin_id, bilde_url)
                    VALUES (:tittel, :innhold, :admin_id, NULL)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tittel' => $tittel,
                ':innhold' => $innhold,
                ':admin_id' => $admin_id
            ]);
        } elseif ($action === "update" && $nyhet_id) {
            $sql = "UPDATE Nyheter SET tittel = :tittel, innhold = :innhold WHERE nyhet_id = :nyhet_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tittel' => $tittel,
                ':innhold' => $innhold,
                ':nyhet_id' => $nyhet_id
            ]);
        } elseif ($action === "delete" && $nyhet_id) {
            $sql = "DELETE FROM Nyheter WHERE nyhet_id = :nyhet_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nyhet_id' => $nyhet_id]);
        }

        header("Location: manage_nyheter.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Feil: " . $e->getMessage();
        header("Location: manage_nyheter.php");
        exit();
    }
}
