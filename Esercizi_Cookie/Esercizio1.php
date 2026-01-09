<?php
////Scrivi un codice PHP per impostare un cookie con il nome "username" e il valore "mario"
$cookie_name = "username";
$cookie_value = "mario";
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day
?>