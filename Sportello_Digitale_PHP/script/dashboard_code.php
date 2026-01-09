<?php
include 'auth.php';

$rows = file('../csv/prenotazioni.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// estraggo intestazione
$header = array_shift($rows);

// ordino solo le righe dati
usort($rows, function ($a, $b) {    //usort ordina un array usando una funzione di confronto 
    $ca = explode(';', $a);
    $cb = explode(';', $b);

    if (count($ca) < 3 || count($cb) < 3) return 0;

    return strcmp($ca[1] . $ca[2], $cb[1] . $cb[2]); //strcmp confronta due stringhe
});
?>