<?php
/*
gestione anagrafica frequenze
*/

//inclue file di configurazione
//include_once ("./Config/API_Config.php");
//include oggetto carte
include_once ("./Model/anagraficaFrequenze.php");
include_once ("./Model/utente.php");
include_once("./Config/API_Config_obj.php");

//include file utility
include_once ("./Utility/utility.php");

//inizializzazione array dati input
$InputData = [];

//inizializzazione struttura response
$response = [
    'RC' => '',
    'DesRC' => '',
    'Frequenze' => ''
];

//impostazione dell'header per handling del JSON e retrieve dei dati
header('Content-Type: application/json');
$PostData = json_decode(file_get_contents('php://input'), true);

$NumeroInputData = 0;

//se sono state trasmesse le info setto le relativa variabile
if (isset($PostData['Token'])) {
    $InputData['Token'] = $PostData['Token'];
    $NumeroInputData++;
}

if (isset($PostData['Azione'])) {
    $InputData['Azione'] = $PostData['Azione'];
    $NumeroInputData++;
}

if (isset($PostData['ID'])) {
    $InputData['ID'] = $PostData['ID'];
    $NumeroInputData++;
}


//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 3)) {
    $RC = 'ac0002';
    $DesRC = 'Parametri non completi';

    goto set_errore;
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $RC = 'ac9999';
    $DesRC = 'Errore generico';
    goto set_errore;
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        $RC = 'ac0003';
        $DesRC = 'Token non valido';

        goto set_errore;
    }

}


//verifica se l'azione e' valida
$AzioneValida = false;
switch ($InputData['Azione']) {
    case 'SEL':
        $AzioneValida = true;
        break;
    case 'SELID':
        $AzioneValida = true;
        break;
}

if (!$AzioneValida) {
    $RC = 'ac0001';
    $DesRC = 'Azione sconosciuta';
    goto set_errore;
}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagFrequenze = new AnagraficaFrequenze();

    //Verifica connessione
    if (!$AnagFrequenze->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista
    $Frequenze = $AnagFrequenze->listaFrequenze();
    //la funzione ha restituito qualcosa
    if (!isset($Frequenze)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Frequenze'] = $Frequenze;

    goto set_response;

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagFrequenze = new AnagraficaFrequenze();

    //Verifica connessione
    if (!$AnagFrequenze->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagFrequenze->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //retrieve carta
    $Frequenze = $AnagFrequenze->listaFrequenze($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Frequenze)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Frequenze'] = $Frequenze;

    goto set_response;

}

set_response:

$data = [
    'dati' => [$response]
];

goto response;

set_errore:

$rows = [];
$row = [
    'RC' => $RC,
    'DesRC' => $DesRC,
    'Frequenze' => []
];
array_push($rows, $row);
$data = [
    'dati' => $rows
];

goto response;

response:
//invio JSON nella response
echo json_encode($data);


exit;
