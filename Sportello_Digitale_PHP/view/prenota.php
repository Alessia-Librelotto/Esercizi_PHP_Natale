<?php include '../script/prenota_code.php'; ?>

<!DOCTYPE html>
<html>
<body>

<h2>Prenota</h2>

<form method="post">
    Data <input type="date" name="data" required><br>
    Ora <input type="time" name="ora" required><br>

    Ufficio
    <select name="ufficio">
        <option>Anagrafe</option>
        <option>Tributi</option>
        <option>URP</option>
    </select><br>

    Nome <input name="nome" required><br>
    Cognome <input name="cognome" required><br>
    Codice Fiscale <input name="codiceFiscale" required><br>
    Email <input name="email" required><br>

    <button>Invia</button>
</form>

<p style="color:red"><?= htmlspecialchars($errore) ?></p>
<p style="color:green"><?= htmlspecialchars($successo) ?></p>

</body>
</html>
