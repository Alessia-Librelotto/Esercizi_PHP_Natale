<?php
session_start();
if (!isset($_SESSION['operatore'])) {
    header("Location: ../view/login.php");
    exit;
}
?>