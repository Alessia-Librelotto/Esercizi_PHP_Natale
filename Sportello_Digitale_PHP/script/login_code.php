<?php
session_start();
$msg="";
if ($_POST) {
    foreach (file('../csv/operatori.csv') as $i=>$r) {
        if ($i==0) continue;
        $c=explode(';',$r);
        if ($c[1]==$_POST['user'] && password_verify($_POST['pass'],$c[2])) {
            $_SESSION['operatore']=$c;
            header("Location: ../view/dashboard.php");
            exit;
        }
    }
    $msg="Credenziali errate";
}
?>