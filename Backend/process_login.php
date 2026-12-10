<?php
session_start();

// Sjekk om brukeren er administrator
if (isset($_SESSION['admin_id'])) {
    header("Location: Admin/start_side.php");
    exit();
}

// Sjekk om brukeren er medlem
if (isset($_SESSION['medlem_id'])) {
    header("Location: Medlem/member_info.php");
    exit();
}

// Sjekk om brukeren er trener
if (isset($_SESSION['trener_id'])) {
    header("Location: Trener/trener_info.php");
    exit();
}

// Hvis ingen er innlogget, send dem til login-siden
header("Location: /Backend/bruker_login.php");
exit();
?>
