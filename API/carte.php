<?php
/*
gestione anagrafica carte
*/

include_once("./Model/anagraficaCarte.php");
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

if (isset($PostData['Carta'])) {
    $InputData['Carta'] = $PostData['Carta'];
    $NumeroInputData++;
}

if (isset($PostData['IdConto'])) {
    $InputData['IdConto'] = $PostData['IdConto'];
    $NumeroInputData++;
}

//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 5)) {
    $Response = new CarteResponse(ResponseRC::PARAMETRI_MANCANTI());
    $Response->send(true);
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
    $Response->send(true);
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        $Response = new CarteResponse(ResponseRC::TOKEN_NON_VALIDO());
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
    $Response = new CarteResponse(ResponseRC::AZIONE_SCONOSCIUTA());
    $Response->send(true);
}

//Azione INS
if ($InputData['Azione'] == 'INS') {
    //Controllo la validità dei parametri
    if ($InputData['Carta'] == '' || $InputData['IdConto'] == '') {
        $Response = new CarteResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se la carta è già esistente
    $VerificaCarta = $AnagCarte->getIdCarta($InputData['Carta']);
    if (isset($VerificaCarta)) {
        $Response = new CarteResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //creazione nuova carta
    $Carta = $AnagCarte->nuovaCarta($InputData['Carta'], $InputData['IdConto']);
    //se la funzione restituisce null
    if (!isset($Carta)) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new CarteResponse(ResponseRC::SUCCESS(), [$Carta]);
    $Response->send(true);
}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if ($InputData['Carta'] == '' || $InputData['IdConto'] == '' || $InputData['ID'] == '') {
        $Response = new CarteResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se la carta è già esistente
    $VerificaCarta = $AnagCarte->getIdCarta($InputData['Carta']);
    if (isset($VerificaCarta) && $VerificaCarta != $InputData['ID']) {
        $Response = new CarteResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new CarteResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //aggiornamento carta
    $Carta = $AnagCarte->aggiornaCarta($InputData['ID'], $InputData['Carta'], $InputData['IdConto']);
    //se la funzione restituisce null
    if (!isset($Carta)) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new CarteResponse(ResponseRC::SUCCESS(), [$Carta]);
    $Response->send(true);

}

//Azione DEL
if ($InputData['Azione'] == 'DEL') {
    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new CarteResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new CarteResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //cancellazione carta
    $eliminato = $AnagCarte->eliminaCarta($InputData['ID']);
    //se la carta non è stato eliminato 
    if (!$eliminato) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new CarteResponse(ResponseRC::SUCCESS());
    $Response->send(true);
}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }


    //retrieve lista carte
    $Carte = $AnagCarte->listaCarte();
    //la funzione ha restituito qualcosa
    if (!isset($Carte)) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new CarteResponse(ResponseRC::SUCCESS(), $Carte);
    $Response->send(true);

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new CarteResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new CarteResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //retrieve carta
    $Carte = $AnagCarte->listaCarte($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Carte)) {
        $Response = new CarteResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new CarteResponse(ResponseRC::SUCCESS(), $Carte);
    $Response->send(true);

}


exit;
