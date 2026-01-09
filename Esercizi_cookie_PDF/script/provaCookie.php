<?php
//Esercizio 3.4 - Form di registrazione: cookie
$colore = $_COOKIE['colore'] ?? 'white';
?>

<!DOCTYPE html>
<html>
<body style="background-color: <?= $colore ?>">
    <h2>Pagina con colore da cookie</h2>
    <a href="../index.php">Torna alla home</a>

</body>
</html>
