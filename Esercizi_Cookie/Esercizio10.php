<?php
//Scrivi un codice PHP per impostare un cookie con accesso solo tramite HTTP (non JavaScript)
setcookie("username", "mario", time() + (86400 * 30), "/", "", false, true);
?>