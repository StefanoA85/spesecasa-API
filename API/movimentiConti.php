<?php
/*
gestione anagrafica spese
*/

//inclue file di configurazione
//include_once ("./Config/API_Config.php");
//include oggetto carte
include_once("./Model/gestioneMovimentiConti.php");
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
    'Movimenti' => '',
    'SpeseAssociate' => ''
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

if (isset($PostData['IdConto'])) {
    $InputData['IdConto'] = $PostData['IdConto'];
    $NumeroInputData++;
}

if (isset($PostData['File'])) {
    $InputData['File'] = $PostData['File'];
    $NumeroInputData++;
}

if (isset($PostData['SpeseDaAssociare'])) {
    $InputData['SpeseDaAssociare'] = $PostData['SpeseDaAssociare'];
    $NumeroInputData++;
}

//fine retrive input data

//verifica validita' dati ricevuti
if (!($NumeroInputData == 6)) {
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
    case 'IMP':
        $AzioneValida = true;
        break;
    case 'ASS':
        $AzioneValida = true;
        break;
    case 'SELASS':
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

//Azione DEL
if ($InputData['Azione'] == 'DEL') {

    //Controllo la validità dei parametri
    if ($InputData['ID'] == '') {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $GestMovimenti->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //cancellazione movimento
    $eliminato = $GestMovimenti->eliminaMovimento($InputData['ID']);
    //se la carta non è stato eliminato 
    if (!$eliminato) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = [];
    $response['SpeseAssociate'] = [];

    goto set_response;


}


//Azione IMP
if ($InputData['Azione'] == 'IMP') {
    //Controllo la validità dei parametri
    if (
        $InputData['File'] == '' || !file_exists($InputData['File']) || $InputData['IdConto'] == ''
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        echo "Cartella corrente: " . getcwd() . '<br>';
        echo realpath('/home/jrptusyt/public_html/ux/' . $InputData['File']) . '<br>';
        echo '/home/jrptusyt/public_html/ux/' . $InputData['File'] . '<br>';
        echo file_exists('/home/jrptusyt/public_html/ux/' . $InputData['File']) . '<br>';
        echo $InputData['IdConto'] . '<br>';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //import dei movimenti
    $MovimentiImportati = $GestMovimenti->importaMovimenti($InputData['IdConto'], $InputData['File']);

    if (!$MovimentiImportati) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = [];
    $response['SpeseAssociate'] = [];

    goto set_response;

}

//Azione SELASS
if ($InputData['Azione'] == 'SELASS') {

    //Controllo la validità dei parametri
    if (
        $InputData['ID'] == ''
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista spese associate ad un movimento
    $SpeseAssociate = $GestMovimenti->listaSpeseAssociate($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($SpeseAssociate)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = [];
    $response['SpeseAssociate'] = $SpeseAssociate;

    goto set_response;

}


//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    //Controllo la validità dei parametri
    if (
        $InputData['IdConto'] == ''
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista spese
    $Movimenti = $GestMovimenti->listaMovimenti($InputData['IdConto']);
    //la funzione ha restituito qualcosa
    if (!isset($Movimenti)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = $Movimenti;
    $response['SpeseAssociate'] = [];

    goto set_response;

}

//Azione ASS
if ($InputData['Azione'] == 'ASS') {

    //Controllo la validità dei parametri
    if (
        $InputData['ID'] == '' || empty($InputData['SpeseDaAssociare'])
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico che le spese da associare siano complete e trasferisco i dati un altro array
    $SpeseDaAssociare = [];

    foreach ($InputData['SpeseDaAssociare'] as $Spesa) {
        if (!array_key_exists("Spesa", $Spesa) || !array_key_exists("Importo", $Spesa) || !array_key_exists("Nota", $Spesa)) {
            $RC = 'ac9999';
            $DesRC = 'Errore generico';
            goto set_errore;
        }
        $SpeseDaAssociare[] = [
            "Spesa" => $Spesa["Spesa"],
            "Importo" => $Spesa["Importo"],
            "Nota" => $Spesa["Nota"]
        ];
    }

    //verifica dell'esistenza del movimento
    if (!$GestMovimenti->esisteID($InputData['ID'])) {
        $RC = 'ac9999';
        $DesRC = 'Movimento non esistente';
        goto set_errore;
    }

    //richiama la funzione per l'associazione delle spese
    if (!$GestMovimenti->associaSpese($InputData['ID'], $SpeseDaAssociare)) {
        $RC = 'ac9999';
        $DesRC = 'Movimento non esistente';
        goto set_errore;
    }

    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = [];
    $response['SpeseAssociate'] = [];

    goto set_response;

}

//Azione SELID
if ($InputData['Azione'] == 'SELID') {

    //Controllo la validità dei parametri
    if (
        $InputData['IdConto'] == '' || $InputData['ID'] == ''
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $GestMovimenti = new GestioneMovimentiConti();

    //Verifica connessione
    if (!$GestMovimenti->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista spese
    $Movimenti = $GestMovimenti->listaMovimenti($InputData['IdConto'], $InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Movimenti)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Movimenti'] = $Movimenti;
    $response['SpeseAssociate'] = [];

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
    'Movimenti' => []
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
