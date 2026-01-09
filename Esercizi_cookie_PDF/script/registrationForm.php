<?php
//Esercizio 3.4 - Form di registrazione: cookie
$nick = $_POST['nick'];
$colore = $_POST['colore'];

if (empty($nick)) {
    echo "Errore: nickname vuoto";
    exit;
}

setcookie("colore", $colore, time() + 3600);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Buongiorno <?= $nick ?></h2>
    <p>I dati inseriti sono:</p>
    <ul>
        <li>Nickname: <?= $nick ?></li>
        <li>Colore: <?= $colore ?></li>
    </ul>

    <a href="provaCookie.php">Prova cookie</a>
</body>
</html>
