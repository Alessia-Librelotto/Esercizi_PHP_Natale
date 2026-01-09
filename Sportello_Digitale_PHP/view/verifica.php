<?php include '../script/verifica_code.php'; ?>
<form method="post">
ID <input name="id"><br>
CF <input name="cf"><br>
<button>Verifica</button>
</form>
<p><?=htmlspecialchars($ris)?></p>
