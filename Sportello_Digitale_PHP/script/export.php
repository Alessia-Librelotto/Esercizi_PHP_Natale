<?php
include 'auth.php';
header("Content-Type:text/csv");
header("Content-Disposition:attachment;filename=export.csv");
readfile('../csv/prenotazioni.csv');
?>