<?php
/*
gestione anagrafica carte
*/

//inclue file di configurazione
//include_once ("./Config/API_Config.php");
//include oggetto carte
include_once("./Model/anagraficaCarte.php");
include_once("./Model/utente.php");
include_once("./Config/API_Config_obj.php");

//include file utility
include_once("./Utility/utility.php");

//inizializzazione array dati input
$InputData = [];

//inizializzazione struttura response
$response = [
    'RC' => '',
    'DesRC' => '',
    'Carte' => ''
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

if (isset($PostData['Carta'])) {
    $InputData['Carta'] = $PostData['Carta'];
    $NumeroInputData++;
}

if (isset($PostData['Conto'])) {
    $InputData['Conto'] = $PostData['Conto'];
    $NumeroInputData++;
}

//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 5)) {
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
    $RC = 'ac0001';
    $DesRC = 'Azione sconosciuta';
    goto set_errore;
}

//Azione INS
if ($InputData['Azione'] == 'INS') {
    //Controllo la validità dei parametri
    if ($InputData['Carta'] == '' || $InputData['Conto'] == '') {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se la carta è già esistente
    $VerificaCarta = $AnagCarte->getIdCarta($InputData['Carta']);
    if (isset($VerificaCarta)) {
        $RC = 'ac0004';
        $DesRC = 'Carta precedentemente inserita in anagrafica';
        goto set_errore;
    }

    //creazione nuova carta
    $Carta = $AnagCarte->nuovaCarta($InputData['Carta'], $InputData['Conto']);
    //se la funzione restituisce null
    if (!isset($Carta)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = $Carta;

    goto set_response;

}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if ($InputData['Carta'] == '' || $InputData['Conto'] == '' || $InputData['ID'] == '') {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se la carta è già esistente
    $VerificaCarta = $AnagCarte->getIdCarta($InputData['Carta']);
    if (isset($VerificaCarta) && $VerificaCarta != $InputData['ID']) {
        $RC = 'ac0004';
        $DesRC = 'Carta precedentemente inserito in anagrafica';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //aggiornamento carta
    $Carta = $AnagCarte->aggiornaCarta($InputData['ID'], $InputData['Carta'], $InputData['Conto']);
    //se la funzione restituisce null
    if (!isset($Carta)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = $Carta;

    goto set_response;

}

//Azione DEL
if ($InputData['Azione'] == 'DEL') {
    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //cancellazione carta
    $eliminato = $AnagCarte->eliminaCarta($InputData['ID']);
    //se la carta non è stato eliminato 
    if (!$eliminato) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = [];

    goto set_response;

}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista carte
    $Carte = $AnagCarte->listaCarte();
    //la funzione ha restituito qualcosa
    if (!isset($Carte)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = $Carte;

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

    $AnagCarte = new AnagraficaCarte();

    //Verifica connessione
    if (!$AnagCarte->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagCarte->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //retrieve carta
    $Carte = $AnagCarte->listaCarte($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Carte)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = $Carte;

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
    'Carte' => []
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
