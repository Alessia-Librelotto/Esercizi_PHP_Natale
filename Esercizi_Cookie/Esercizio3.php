<?php
//Scrivi un codice PHP per verificare se un cookie esiste
if(isset($_COOKIE["username"])) {
    echo "Il cookie 'username' esiste";
} else {
    echo "Il cookie 'username' non esiste";
}
?>