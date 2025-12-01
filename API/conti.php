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
    $Response = new ContiResponse(ResponseRC::PARAMETRI_MANCANTI());
    $Response->send(true);
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
    $Response->send(true);
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        $Response = new ContiResponse(ResponseRC::TOKEN_NON_VALIDO());
        $Response->send(true);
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
    $Response = new ContiResponse(ResponseRC::AZIONE_SCONOSCIUTA());
    $Response->send(true);
    
}

//Azione INS
if ($InputData['Azione'] == 'INS') {
    //Controllo la validità dei parametri
    if ($InputData['Conto'] == '' || $InputData['Intestatario'] == '') {
        $Response = new ContiResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se il conto è già esistente
    $VerificaConto = $AnagConti->getIdConto($InputData['Conto']);
    if (isset($VerificaConto)) {
        $Response = new ContiResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //creazione nuovo conto
    $Conto = $AnagConti->nuovoConto($InputData['Conto'], $InputData['Intestatario']);
    //se la funzione restituisce null
    if (!isset($Conto)) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new ContiResponse(ResponseRC::SUCCESS(),[$Conto]);
    $Response->send(true);

}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if ($InputData['Conto'] == '' || $InputData['Intestatario'] == '' || $InputData['ID'] == '') {
        $Response = new ContiResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se il conto è già esistente
    $VerificaConto = $AnagConti->getIdConto($InputData['Conto']);
    if (isset($VerificaConto) && $VerificaConto != $InputData['ID']) {
        $Response = new ContiResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new ContiResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //aggiornamento conto
    $Conto = $AnagConti->aggiornaConto($InputData['ID'], $InputData['Conto'], $InputData['Intestatario']);
    //se la funzione restituisce null
    if (!isset($Conto)) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new ContiResponse(ResponseRC::SUCCESS(),[$Conto]);
    $Response->send(true);

}

//Azione DEL
if ($InputData['Azione'] == 'DEL') {
    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new ContiResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new ContiResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //cancellazione conto
    $eliminato = $AnagConti->eliminaConto($InputData['ID']);
    //se il conto non è stato eliminato 
    if (!$eliminato) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new ContiResponse(ResponseRC::SUCCESS());
    $Response->send(true);

}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }


    //retrieve lista conti
    $Conti = $AnagConti->listaConti();
    //la funzione ha restituito qualcosa
    if (!isset($Conti)) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new ContiResponse(ResponseRC::SUCCESS(),$Conti);
    $Response->send(true);

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new ContiResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagConti = new AnagraficaConti();

    //Verifica connessione
    if (!$AnagConti->ready()) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagConti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new ContiResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //retrieve conto
    $Conti = $AnagConti->listaConti($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Conti)) {
        $Response = new ContiResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new ContiResponse(ResponseRC::SUCCESS(),$Conti);
    $Response->send(true);

}


exit;
