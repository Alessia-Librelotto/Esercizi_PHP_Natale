<?php include '../script/dashboard_code.php'; ?>

<!DOCTYPE html>
<html>
<body>

<h2>Dashboard</h2>
<a href="../script/export.php">Export CSV</a> |
<a href="../script/logout.php">Logout</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Data</th>
    <th>Ora</th>
    <th>Ufficio</th>
    <th>Stato</th>
    <th>Azioni</th>
</tr>


<?php 
/* Per ogni riga:
- divide la stringa usando ;
- ottiene un array $c
- scarta la riga se ha meno di 9 campi */

foreach ($rows as $r): 
    $c = explode(';', $r);
    if (count($c) < 9) continue;
?>
<tr>
    <td><?=htmlspecialchars($c[0])?></td>
    <td><?=htmlspecialchars($c[1])?></td>
    <td><?=htmlspecialchars($c[2])?></td>
    <td><?=htmlspecialchars($c[3])?></td>
    <td><?=htmlspecialchars($c[8])?></td>
    <td>
        <?php if ($c[8] === 'INSERITA'): ?>
        <form method="post" action="../script/azione.php" style="display:inline">
            <input type="hidden" name="id" value="<?=$c[0]?>">
            <button name="azione" value="CONFERMATA">Conferma</button>
            <button name="azione" value="ANNULLATA">Annulla</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
