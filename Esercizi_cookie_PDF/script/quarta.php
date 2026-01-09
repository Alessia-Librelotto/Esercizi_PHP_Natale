<?php
//Esercizio 3.2-3.3 - Scelta colore
include "../model/config.php";

// Recupero SOLO dalla sessione 
$colore = $_SESSION['colore'] ?? 'white';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quarta pagina</title>
</head>
<body style="background-color: <?= $colore ?>">

    <h2>Quarta pagina</h2>
    <a href="../index.php">Torna alla home</a>
</body>
</html>
