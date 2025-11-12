<?php
//set fuso orario
date_default_timezone_set('Europe/Rome');

//Estrazione Timestamp da utilizzare nel software
$Now = new DateTime('now');
$TmNow = $Now->format('Y-m-d H:i:s');

//settaggio parametri per visualizzazione errori PHP
$Debug = 1;
if ($Debug == 1) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

//Parametri connessione al database MySQL
$MySQL_Servername = "localhost";
$MySQL_Username = "jrptusyt_dbUser";
$MySQL_Password = "Uo=fz=c2uZMsilJRSPq$";
$MySQL_DbName = "jrptusyt_spesecasa";

//Parametri Client Google
$ClientId = '980197758497-cs70hop40rf5chmdumsc89m1eebh0nlp.apps.googleusercontent.com';
$ClientSecret = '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';
$RedirectUri = 'https://devrosamy-spesecasa.netsons.org/ux/landingGoogle.php';
$TargetUrl = 'https://devrosamy-spesecasa.netsons.org/ui/login';

//Timeout logon in minuti
$LogonTimeout = 5;
?>