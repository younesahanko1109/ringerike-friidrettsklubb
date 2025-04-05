<?php
session_start();
session_unset();
session_destroy();

// Send brukeren til forsiden
header("Location: ../index.php");
exit();
