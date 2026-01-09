<?php
//Scrivi un codice PHP per impostare un cookie con HTTPS abilitato
setcookie("username", "mario", time() + (86400 * 30), "/", "", true, true);
//true: Il cookie sarà trasmesso solo su connessioni sicure HTTPS
//true: Il cookie non sarà accessibile da JavaScript
?>