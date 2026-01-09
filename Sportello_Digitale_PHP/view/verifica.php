<?php include '../script/verifica_code.php'; ?>

<!DOCTYPE html>
<html>
<body>
    <form method="post">
    ID <input name="id"><br>
    CF <input name="cf"><br>
    <button>Verifica</button>
    </form>

    <p><?=htmlspecialchars($ris)?></p>
    
</body>
</html>
