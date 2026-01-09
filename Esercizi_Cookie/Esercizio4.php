<?php
//Scrivi un codice PHP per eliminare un cookie
if(isset($_COOKIE["username"])) {
    setcookie("username", "", time() - 3600, "/");
    echo "Il cookie 'username' è stato eliminato.";
} else {
    echo "Il cookie 'username' non esiste.";
}
?>