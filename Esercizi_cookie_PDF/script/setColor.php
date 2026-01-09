<?php
//Esercizio 3.2-3.3 - Scelta colore
$colore = $_POST['colore'];
$_SESSION['colore'] = $colore;
?>

<!DOCTYPE html>
<html>
<body style="background-color: <?= $colore ?>">
    <h2>Pagina seconda</h2>

    <form action="terza.php" method="post">
        <input type="hidden" name="colore" value="<?= $colore ?>">
        <input type="submit" value="Vai alla terza">
    </form>
</body>
</html>
