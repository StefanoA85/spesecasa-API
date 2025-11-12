<?php
/*
gestione anagrafica spese
*/

//inclue file di configurazione
//include_once ("./Config/API_Config.php");
//include oggetto carte
include_once("./Model/anagraficaSpese.php");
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
    if (
        $InputData['DescSpesa'] == '' || $InputData['Attivo'] == '' ||
        $InputData['Frequenza'] == '' || $InputData['ImportoPagamento'] == '' ||
        $InputData['SpesaCartaCredito'] == ''
    ) {

        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se la spesa è già esistente
    $VerificaSpesa = $AnagSpese->getIdSpesa($InputData['DescSpesa']);
    if (isset($VerificaSpesa)) {
        $RC = 'ac0004';
        $DesRC = 'Carta precedentemente inserita in anagrafica';
        goto set_errore;
    }

    //se la spese deve essere Carta di credito verifico se già ne esiste una
    if ($InputData['SpesaCartaCredito'] == 1) {
        $VerificaSpesaCC = $AnagSpese->esisteSpesaCC();
        if ($VerificaSpesaCC) {
            $RC = 'ac9999';
            $DesRC = 'Spesa CC già esistente';
            goto set_errore;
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
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Carte'] = $Spesa;

    goto set_response;

}

//Azione UPD
if ($InputData['Azione'] == 'UPD') {
    //Controllo la validità dei parametri
    if (
        $InputData['DescSpesa'] == '' || $InputData['Attivo'] == '' ||
        $InputData['Frequenza'] == '' || $InputData['ImportoPagamento'] == '' ||
        $InputData['SpesaCartaCredito'] == ''
    ) {
        $RC = 'ac0002';
        $DesRC = 'Parametri non completi';
        goto set_errore;
    }

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se la carta è già esistente
    $VerificaSpesa = $AnagSpese->getIdSpesa($InputData['DescSpesa']);
    if (isset($VerificaSpesa) && $VerificaSpesa != $InputData['ID']) {
        $RC = 'ac0004';
        $DesRC = 'Spesa precedentemente inserita in anagrafica';
        goto set_errore;
    }

    //se la spese deve essere Carta di credito verifico se già ne esiste una
    if ($InputData['SpesaCartaCredito'] == 1) {
        $VerificaSpesaCC = $AnagSpese->esisteSpesaCC($InputData['ID']);
        if ($VerificaSpesaCC) {
            $RC = 'ac9999';
            $DesRC = 'Spesa CC già esistente';
            goto set_errore;
        }
    }

    //se la spese deve essere disattiva verifico se il saldo è a zero
    if ($InputData['Attivo'] == 0) {
        $Spesa = $AnagSpese->listaSpese($InputData['ID']);
        if ($Spesa[0]['Saldo'] != 0) {
            $RC = 'ac9999';
            $DesRC = 'Saldo spesa non zero';
            goto set_errore;
        }
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //aggiornamento carta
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
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Spese'] = $Spesa;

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

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //verifico se il saldo è a zero
    $Spesa = $AnagSpese->listaSpese($InputData['ID']);
    if (!isset($Spesa)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    if ($Spesa[0]['Saldo'] != 0) {
        $RC = 'ac0005';
        $DesRC = 'Saldo Spesa non a zero';
        goto set_errore;
    }

    //cancellazione Spesa
    $eliminato = $AnagSpese->eliminaSpesa($InputData['ID']);
    //se la carta non è stato eliminato 
    if (!$eliminato) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Spese'] = [];

    goto set_response;

}

//Azione SEL
if ($InputData['Azione'] == 'SEL') {

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }


    //retrieve lista spese
    $Spese = $AnagSpese->listaSpese();
    //la funzione ha restituito qualcosa
    if (!isset($Spese)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Spese'] = $Spese;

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

    $AnagSpese = new AnagraficaSpese();

    //Verifica connessione
    if (!$AnagSpese->ready()) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }

    //verifico se l'ID è effettivamente presente in anagrafica
    $VerificaID = $AnagSpese->esisteID($InputData['ID']);
    if (!$VerificaID) {
        $RC = 'ac0005';
        $DesRC = 'ID non presente in anagrafica';
        goto set_errore;
    }

    //retrieve carta
    $Spese = $AnagSpese->listaSpese($InputData['ID']);
    //la funzione ha restituito qualcosa
    if (!isset($Spese)) {
        $RC = 'ac9999';
        $DesRC = 'Errore generico';
        goto set_errore;
    }
    //se la funzione non ha restituito null setto i parametri di uscita
    $response['RC'] = 'ac0000';
    $response['DesRC'] = 'Azione portata a termine';
    $response['Spese'] = $Spese;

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
    'Spese' => []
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
