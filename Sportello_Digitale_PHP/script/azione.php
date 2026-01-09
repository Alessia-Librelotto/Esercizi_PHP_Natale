<?php
// Serve per cambiare lo stato di una prenotazione
include 'auth.php';
$id=$_POST['id']; $az=$_POST['azione'];
$rows=file('../csv/prenotazioni.csv');
$out=[];
foreach($rows as $r){
    $c=explode(';',$r);
    if($c[0]==$id){$c[8]=$az;$r=implode(';',$c);}
    $out[]=$r;
}
file_put_contents('../csv/prenotazioni.csv',implode('',$out));
file_put_contents('../csv/log_operazioni.csv',
time().";".$_SESSION['operatore'][0].";$az;$id\n",
FILE_APPEND);
header("Location: ../view/dashboard.php");
