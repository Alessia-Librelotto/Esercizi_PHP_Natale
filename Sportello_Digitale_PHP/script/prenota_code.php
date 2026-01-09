<?php
$errore = $successo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'];
    $ora = $_POST['ora'];
    $ufficio = $_POST['ufficio'];
    $nome = trim($_POST['nome']);
    $cognome = trim($_POST['cognome']);
    $cf = trim($_POST['codiceFiscale']);
    $email = trim($_POST['email']); 

    if ($data < date('Y-m-d')) {
        $errore = "Data nel passato";
    } elseif (!preg_match('/^\d{2}:\d{2}$/', $ora)) { // preg_match verifica il formato
        $errore = "Ora non valida";
    } elseif (strlen($cf) != 16) { //strlen conta i caratteri
        $errore = "Codice fiscale non valido";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //f ilter_var verifica il formato email
        $errore = "Email non valida";
    }

    if (!$errore) {
        $rows = file('../csv/prenotazioni.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($rows as $i => $r) {
            if ($i === 0) continue;

            $c = explode(';', $r);
            if (count($c) < 9) continue;

            if (
                $c[1] === $data &&
                $c[2] === $ora &&
                $c[3] === $ufficio &&
                in_array($c[8], ['INSERITA', 'CONFERMATA'])
            ) {
                $errore = "Slot già occupato";
                break;
            }
        }
    }

    if (!$errore) {
        $id = time() . rand(100, 999);
        $line = implode(';', [
            $id, $data, $ora, $ufficio,
            $nome, $cognome, $cf, $email,
            'INSERITA', time()
        ]);
        file_put_contents('../csv/prenotazioni.csv', "\n" . $line, FILE_APPEND);
        $successo = "Prenotazione inserita. Codice: " . $id;
    }
}
