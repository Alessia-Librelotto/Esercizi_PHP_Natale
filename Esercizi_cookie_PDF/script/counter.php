<?php
//Esercizio 3.1 - Contatore Sessione: sessione
include "../model/config.php";

if (!isset($_SESSION['count'])) {
    $_SESSION['count'] = 1;
} else {
    $_SESSION['count']++;
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Contatore visite</h2>
    <p>Hai visitato questa pagina <?= $_SESSION['count'] ?> volte</p>
    <a href="counter.php">Ricarica</a>
</body>
</html>
