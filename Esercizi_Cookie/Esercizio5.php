<?php
//Scrivi un codice PHP per impostare un cookie con scadenza di 7 giorni
setcookie("username", "mario", time() + (7 * 24 * 60 * 60), "/");
?>