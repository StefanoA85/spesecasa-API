<?php
/*
gestione anagrafica spese
*/


include_once("./Model/anagraficaSpese.php");
include_once("./Model/utente.php");
include_once("./Model/modello.php");
include_once("./Model/Response.php");
include_once("./Config/API_Config_obj.php");

//include file utility
include_once("./Utility/utility.php");

//inizializzazione array dati input
$InputData = [];

//inizializzazione struttura response
$response = [
    'RC' => '',
    'DesRC' => '',
    'Spese' => ''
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

if (isset($PostData['DescSpesa'])) {
    $InputData['DescSpesa'] = $PostData['DescSpesa'];
    $NumeroInputData++;
}

if (isset($PostData['Attivo'])) {
    $InputData['Attivo'] = $PostData['Attivo'];
    $NumeroInputData++;
}

if (isset($PostData['Frequenza'])) {
    $InputData['Frequenza'] = $PostData['Frequenza'];
    $NumeroInputData++;
}

if (isset($PostData['ImportoPagamento'])) {
    $InputData['ImportoPagamento'] = $PostData['ImportoPagamento'];
    $NumeroInputData++;
}

if (isset($PostData['SpesaCartaCredito'])) {
    $InputData['SpesaCartaCredito'] = $PostData['SpesaCartaCredito'];
    $NumeroInputData++;
}

//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 8)) {
    $Response = new SpeseResponse(ResponseRC::PARAMETRI_MANCANTI());
    $Response->send(true);
}

//inizializzazione oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
    $Response->send(true);
}

$ApiConfig = new API_Config();

//se debug attivo ignora controllo token
if (!$ApiConfig->Debug) {

    //verifica validita' Token
    if (!$Utente->tokenValido($InputData['Token'])) {
        $Response = new SpeseResponse(ResponseRC::TOKEN_NON_VALIDO());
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
    $Response = new SpeseResponse(ResponseRC::AZIONE_SCONOSCIUTA());
    $Response->send(true);
}





//Azione INS
if ($InputData['Azione'] == 'INS') {
    //Controllo la validità dei parametri
    if (
        $InputData['DescSpesa'] == '' || $InputData['Attivo'] == '' ||
        $InputData['Frequenza'] == '' || $InputData['ImportoPagamento'] == '' ||
        $InputData['SpesaCartaCredito'] == ''
    ) {

        $Response = new SpeseResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se la spesa è già esistente
    $VerificaSpesa = $AnagSpese->getIdSpesa($InputData['DescSpesa']);
    if (isset($VerificaSpesa)) {
        $Response = new SpeseResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //se la spese deve essere Carta di credito verifico se già ne esiste una
    if ($InputData['SpesaCartaCredito'] == 1) {
        $VerificaSpesaCC = $AnagSpese->esisteSpesaCC();
        if ($VerificaSpesaCC) {
            $Response = new SpeseResponse(ResponseRC::SPESA_CC_ESISTENTE());
            $Response->send(true);
        }
    }


    //creazione nuova spesa
    $Spesa = $AnagSpese->nuovaSpesa(
        $InputData['DescSpesa'],
        $InputData['Frequenza'],
        $InputData['Attivo'],
        $InputData['ImportoPagamento'],
        $InputData['SpesaCartaCredito']
    );
    //se la funzione restituisce null
    if (!isset($Spesa)) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new SpeseResponse(ResponseRC::SUCCESS(), [$Spesa]);
    $Response->send(true);

}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if (
        $InputData['DescSpesa'] == '' || $InputData['Attivo'] == '' ||
        $InputData['Frequenza'] == '' || $InputData['ImportoPagamento'] == '' ||
        $InputData['SpesaCartaCredito'] == ''
    ) {
        $Response = new SpeseResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se la carta è già esistente
    $VerificaSpesa = $AnagSpese->getIdSpesa($InputData['DescSpesa']);
    if (isset($VerificaSpesa) && $VerificaSpesa != $InputData['ID']) {
        $Response = new SpeseResponse(ResponseRC::ID_ESISTENTE());
        $Response->send(true);
    }

    //se la spese deve essere Carta di credito verifico se già ne esiste una
    if ($InputData['SpesaCartaCredito'] == 1) {
        $VerificaSpesaCC = $AnagSpese->esisteSpesaCC($InputData['ID']);
        if ($VerificaSpesaCC) {
            $Response = new SpeseResponse(ResponseRC::SPESA_CC_ESISTENTE());
            $Response->send(true);
        }
    }

    //se la spese deve essere disattiva verifico se il saldo è a zero
    if ($InputData['Attivo'] == 0) {
        $Spesa = $AnagSpese->listaSpese($InputData['ID']);
        if ($Spesa[0]['Saldo'] != 0) {
            $Response = new SpeseResponse(ResponseRC::SALDO_SPESA_NON_ZERO());
            $Response->send(true);
        }
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new SpeseResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //aggiornamento spesa
    $Spesa = $AnagSpese->aggiornaSpesa(
        $InputData['ID'],
        $InputData['DescSpesa'],
        $InputData['Frequenza'],
        $InputData['Attivo'],
        $InputData['ImportoPagamento'],
        $InputData['SpesaCartaCredito']
    );
    //se la funzione restituisce null
    if (!isset($Spesa)) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new SpeseResponse(ResponseRC::SUCCESS(), [$Spesa]);
    $Response->send(true);

}

//Azione DEL
if ($InputData['Azione'] == 'DEL') {
    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new SpeseResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new SpeseResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //verifico se il saldo è a zero
    $Spesa = $AnagSpese->listaSpese($InputData['ID']);
    if (!isset($Spesa)) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }


    if ($Spesa[0]['Saldo'] != 0) {
        $Response = new SpeseResponse(ResponseRC::SALDO_SPESA_NON_ZERO());
        $Response->send(true);
    }

    //cancellazione Spesa
    $eliminato = $AnagSpese->eliminaSpesa($InputData['ID']);
    //se la carta non è stato eliminato 
    if (!$eliminato) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new SpeseResponse(ResponseRC::SUCCESS());
    $Response->send(true);

}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }


    //retrieve lista spese
    $Spese = $AnagSpese->listaSpese();
    //la funzione ha restituito qualcosa
    if (!isset($Spese)) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new SpeseResponse(ResponseRC::SUCCESS(), $Spese);
    $Response->send(true);

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $Response = new SpeseResponse(ResponseRC::PARAMETRI_MANCANTI());
        $Response->send(true);
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $Response = new SpeseResponse(ResponseRC::ID_NON_PRESENTE());
        $Response->send(true);
    }

    //retrieve carta
    $Spese = $AnagSpese->listaSpese($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Spese)) {
        $Response = new SpeseResponse(ResponseRC::ERRORE_GENERICO());
        $Response->send(true);
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $Response = new SpeseResponse(ResponseRC::SUCCESS(), $Spese);
    $Response->send(true);

}


exit;
