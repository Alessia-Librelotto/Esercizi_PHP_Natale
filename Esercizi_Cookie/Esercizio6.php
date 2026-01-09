<?php
//Scrivi un codice PHP per contare quante volte un utente ha visitato una pagina utilizzando un cookie
$visite = 1;
if(isset($_COOKIE["visit_count"])) {
    $visit_count = $_COOKIE["visit_count"] + 1;
} 
setcookie('visite', $visite, time() + 86400); // 1 giorno
echo "Hai visitato questa pagina $visite volte.";
?>