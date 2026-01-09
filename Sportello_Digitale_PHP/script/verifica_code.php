<?php
$ris = "";
if ($_POST) {
    foreach (file('../csv/prenotazioni.csv') as $r) {
        $c = explode(';',$r);
        if ($c[0]==$_POST['id'] && $c[6]==$_POST['cf']) {
            $ris = "Data: $c[1] Ora: $c[2] Ufficio: $c[3] Stato: $c[8]";
        }
    }
    if (!$ris) $ris = "Prenotazione non trovata";
}
?>