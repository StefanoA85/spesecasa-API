<?php
/*
gestione anagrafica frequenze
*/

//inclue file di configurazione
//include_once ("./Config/API_Config.php");
//include oggetto carte
include_once("./Model/anagraficaFrequenze.php");
include_once("./Model/utente.php");
include_once("./Model/modello.php");
include_once("./Model/Response.php");
include_once("./Config/API_Config_obj.php");

//include file utility
include_once("./Utility/utility.php");

//inizializzazione array dati input
$InputData = [];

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
    $Response = new FrequenzeResponse(ResponseRC::PARAMETRI_MANCANTI());
    $Response->send(true);
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $Response = new FrequenzeResponse(ResponseRC::ERRORE_GENERICO());
    $Response->send(true);
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        $Response = new FrequenzeResponse(ResponseRC::TOKEN_NON_VALIDO());
        $Response->send(true);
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
    $Response = new FrequenzeResponse(ResponseRC::AZIONE_SCONOSCIUTA());
    $Response->send(true);
}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagFrequenze = new AnagraficaFrequenze();

    //Verifica connessione
    if (!$AnagFrequenze->ready()) {
        $Response = new FrequenzeResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }


    //retrieve lista
    $Frequenze = $AnagFrequenze->listaFrequenze();
    //la funzione ha restituito qualcosa
    if (!isset($Frequenze)) {
        $Response = new FrequenzeResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new FrequenzeResponse(ResponseRC::SUCCESS(), $Frequenze);
    $Response->send(true);

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new FrequenzeResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagFrequenze = new AnagraficaFrequenze();

    //Verifica connessione
    if (!$AnagFrequenze->ready()) {
        $Response = new FrequenzeResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagFrequenze->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new FrequenzeResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //retrieve carta
    $Frequenze = $AnagFrequenze->listaFrequenze($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Frequenze)) {
        $Response = new FrequenzeResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new FrequenzeResponse(ResponseRC::SUCCESS(), $Frequenze);
    $Response->send(true);

}

exit;
