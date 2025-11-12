<?php
/*
gestione anagrafica conti
*/

include_once("./Model/anagraficaConti.php");
include_once("./Model/utente.php");
include_once("./Model/modello.php");
include_once("./Model/Response.php");
include_once("./Config/API_Config_obj.php");

//include file utility
include_once("./Utility/utility.php");

function sendResponse(array $event, array $Conti = []): void
{

    $response = new ContiResponse($event,$Conti);
    //invio JSON nella response
    $data = new ApiResponse($response);
    echo $data->toJson();
    exit;

}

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

if (isset($PostData['Intestatario'])) {
    $InputData['Intestatario'] = $PostData['Intestatario'];
    $NumeroInputData++;
}

if (isset($PostData['Conto'])) {
    $InputData['Conto'] = $PostData['Conto'];
    $NumeroInputData++;
}

//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 5)) {
    sendResponse(ResponseEvents::PARAMETRI_MANCANTI);
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    sendResponse(ResponseEvents::ERRORE_GENERICO);
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        sendResponse(ResponseEvents::TOKEN_NON_VALIDO);
    }

}


//verifica se l'azione e' valida
$AzioneValida = false;
switch ($InputData['Azione']) {
    case 'INS':
        $AzioneValida = true;
        break;
    case 'UPD':
        $AzioneValida = true;
        break;
    case 'DEL':
        $AzioneValida = true;
        break;
    case 'SEL':
        $AzioneValida = true;
        break;
    case 'SELID':
        $AzioneValida = true;
        break;
}

if (!$AzioneValida) {
    sendResponse(ResponseEvents::AZIONE_SCONOSCIUTA);
}

//Azione INS
if ($InputData['Azione'] == 'INS') {
    //Controllo la validità dei parametri
    if ($InputData['Conto'] == '' || $InputData['Intestatario'] == '') {
        sendResponse(ResponseEvents::PARAMETRI_MANCANTI);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }

    //verifico se il conto è già esistente
    $VerificaConto = $AnagConti->getIdConto($InputData['Conto']);
    if (isset($VerificaConto)) {
        sendResponse(ResponseEvents::ID_ESISTENTE);
    }

    //creazione nuovo conto
    $Conto = $AnagConti->nuovoConto($InputData['Conto'], $InputData['Intestatario']);
    //se la funzione restituisce null
    if (!isset($Conto)) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    sendResponse(ResponseEvents::SUCCESS,$Conto);

}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if ($InputData['Conto'] == '' || $InputData['Intestatario'] == '' || $InputData['ID'] == '') {
        sendResponse(ResponseEvents::PARAMETRI_MANCANTI);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }

    //verifico se il conto è già esistente
    $VerificaConto = $AnagConti->getIdConto($InputData['Conto']);
    if (isset($VerificaConto) && $VerificaConto != $InputData['ID']) {
        sendResponse(ResponseEvents::ID_ESISTENTE);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        sendResponse(ResponseEvents::ID_NON_PRESENTE);
    }

    //aggiornamento conto
    $Conto = $AnagConti->aggiornaConto($InputData['ID'], $InputData['Conto'], $InputData['Intestatario']);
    //se la funzione restituisce null
    if (!isset($Conto)) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    sendResponse(ResponseEvents::SUCCESS,$Conto);

}

//Azione DEL
if ($InputData['Azione'] == 'DEL') {
    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        sendResponse(ResponseEvents::PARAMETRI_MANCANTI);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        sendResponse(ResponseEvents::ID_NON_PRESENTE);
    }

    //cancellazione conto
    $eliminato = $AnagConti->eliminaConto($InputData['ID']);
    //se il conto non è stato eliminato 
    if (!$eliminato) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    sendResponse(ResponseEvents::SUCCESS);

}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }


    //retrieve lista conti
    $Conti = $AnagConti->listaConti();
    //la funzione ha restituito qualcosa
    if (!isset($Conti)) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    sendResponse(ResponseEvents::SUCCESS,$Conti);

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        sendResponse(ResponseEvents::PARAMETRI_MANCANTI);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        sendResponse(ResponseEvents::ID_NON_PRESENTE);
    }

    //retrieve conto
    $Conti = $AnagConti->listaConti($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Conti)) {
        sendResponse(ResponseEvents::ERRORE_GENERICO);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    sendResponse(ResponseEvents::SUCCESS,$Conti);

}


exit;
