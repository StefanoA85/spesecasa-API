<?php
/*
ricevuto tramite metodo GET un code
da google, verifica che il code rappresenti un accesso valido
e registra il token d'accesso come loggato
*/

include_once ("./Model/google.php");
include_once ("./Model/utente.php");
include_once ("./Config/API_Config_obj.php");

$Config = new API_Config();

$GoogleClient = new Google();

//verifica valorizzazione input state e valorizza relativa variabile
if (isset($_GET["state"])) {
    $Azione = $_GET["state"];
} else {
    $RC = 'lg0004';
    $RcDes = 'Parametri non validi';
    $Token = '';
    goto fine;
}

//verifica valorizzazione input code ed estrazione parametri dal client Google
if (isset($_GET["code"])) {
    $Code = $_GET["code"];
    $InfoUtente = $GoogleClient->estraiInfoUtente($Code);
    if (!isset($InfoUtente)) {
        $RC = 'lg0004';
        $RcDes = 'Parametri non validi';
        $Token = '';
        goto fine;
    }
} else {
    $RC = 'lg0004';
    $RcDes = 'Parametri non validi';
    $Token = '';
    goto fine;
}


//istanzio oggetto utente
$Utente = new utente();

if (!$Utente->ready()) {
    $RC = 'lg0003';
    $RcDes = 'Errore durante il logon: errore di connessione';
    $Token = '';
    goto fine;
}

//verifica se l'utente è abilitato al login
$LoginAutorizzato = $Utente->utenteAutorizzato($InfoUtente['Email']);

//verifica che il token d'accesso non è già stato usato
$TokenEsistente = $Utente->tokenEsistente($InfoUtente['Token']);


//se il login dell'utente è autorizzato
//e il token non è già stato utilizzato
if ($LoginAutorizzato && !$TokenEsistente) {
    //registro token e relative info utente nel database
    //se la registrazione è avenuta con sucesso 
    if ($Utente->registraAccesso($InfoUtente['Token'], $InfoUtente['Email'], $InfoUtente['Nome'], $InfoUtente['Cognome'])) {
        //imposto parametri redirect
        $RC = 'lg0000';
        $RcDes = 'Logon avvenuto con successo';
        $Token = $InfoUtente['Token'];
        goto fine;
    } else {
        //lascio parametri vuoti
        $RC = 'lg0003';
        $RcDes = 'Errore durante il logon: fallita registrazione';
        $Token = '';
        goto fine;
    }
} else {
    //setto codici ritorno
    if (!$LoginAutorizzato) {
        $RC = 'lg0002';
        $RcDes = 'Errore durante il logon: utente non autorizzato';
        $Token = '';
        goto fine;
    }
    if (!$TokenValido) {
        $RC = 'lg0001';
        $RcDes = 'Errore durante il logon: token non valido';
        $Token = '';
        goto fine;
    }

}

fine:

$Parametri = '?Rc=' . $RC . '&RcDes=' . $RcDes . '&Token=' . $Token;


//redirect al front end con la comunicazione del login

header('Location: ' . $Config->TargetUrl . $Parametri);

