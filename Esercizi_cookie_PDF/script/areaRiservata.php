<?php
//Esercizio 3.6 - Area riservata: sessione
include "../model/config.php";
?>

<!DOCTYPE html>
<html>
<body>
<?php if (isset($_SESSION['login'])): ?>
    <h2>Sei autorizzato</h2>
<?php else: ?>
    <h2>Siamo spiacenti, questa pagina è riservata</h2>
<?php endif; ?>
</body>
</html>
