<?php
//Esercizio 3.2-3.3 - Scelta colore
include "../model/config.php";

if (isset($_POST['colore'])) {
    $_SESSION['colore'] = $_POST['colore'];
}

// Recupero dalla sessione 
$colore = $_SESSION['colore'] ?? 'white';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Terza pagina</title>
</head>
<body style="background-color: <?= $colore ?>">

    <h2>Terza pagina</h2>

    <a href="quarta.php">Vai alla quarta pagina</a>

</body>
</html>
