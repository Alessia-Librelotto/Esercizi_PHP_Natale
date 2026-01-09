<?php
//Esercizio 3.5 - Login e logout: sessione
include "../model/config.php";

$nick = $_POST['nick'];

if (!empty($nick)) {
    $_SESSION['login'] = $nick;
}
?>

<!DOCTYPE html>
<html>
<body>
<?php if (isset($_SESSION['login'])): ?>
    <p>Benvenuto <?= $_SESSION['login'] ?>, login effettuato</p>
    <a href="logout.php">Logout</a><br>
    <a href="../index.php">Torna alla home</a>

<?php else: ?>
    <p>Login fallito</p>
<?php endif; ?>
</body>
</html>
