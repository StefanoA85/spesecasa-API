<?php
/*
dato un Token d'acesso valido
trasmesso tramite JSON con il metodo POST
lo script restituisce un JSON con le info dell'utente loggato
*/


//include oggetti
include_once ("./Model/utente.php");

//impostazione dell'header per handling del JSON e retrieve dei dati
header('Content-Type: application/json');
$PostData = json_decode(file_get_contents('php://input'), true);

//se è stato inviato il Token d'accesso setto la relativa variabile
if (isset($PostData['Token'])) {
    $Token = $PostData['Token'];
} else {
    goto set_empty_response;
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    goto set_empty_response;
}

//verificare che il token sia registrato e valido
if (!$Utente->tokenValido($Token)) {
    goto set_empty_response;
}

//recupero info Utente
$InfoUtente = $Utente->estraiInfoUtente($Token);

if (!isset($InfoUtente)) {
    goto set_empty_response;
}

$response = $InfoUtente;

goto response;

set_empty_response:

$response = [
    'Tkn' => '',
    'Nome' => '',
    'Cognome' => '',
    'Email' => '',
];


response:

$data = [
    'dati' => [$response]
];

//invio JSON nella response
echo json_encode($data);

exit;