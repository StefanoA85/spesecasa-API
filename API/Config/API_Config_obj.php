<?php

class API_Config
{

    //Se si e' in fase di debug
    public $Debug = 1;

    //Timeout logon in minuti
    public $LogonTimeout = 5;

    //Se bypassare la validita' del Token
    public $BypassToken = 1;

    //Parametri connessione al database MySQL
    public $MySQL_Servername = "localhost";
    public $MySQL_Username = "jrptusyt_dbUser";
    public $MySQL_Password = "Uo=fz=c2uZMsilJRSPq$";
    public $MySQL_DbName = "jrptusyt_spesecasa";

    //Parametri Client Google
    public $ClientId = '980197758497-cs70hop40rf5chmdumsc89m1eebh0nlp.apps.googleusercontent.com';
    public $ClientSecret = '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';
    public $RedirectUri = 'https://devrosamy-spesecasa.netsons.org/ux/landingGoogle.php';
    public $TargetUrl = 'https://devrosamy-spesecasa.netsons.org/ui/login';

    //timestamp esecuzione script
    private $TmNow = null;

    public function __construct()
    {
        //set fuso orario
        date_default_timezone_set('Europe/Rome');

        //Estrazione Timestamp da utilizzare nel software
        $Now = new DateTime('now');
        $this->TmNow = $Now->format('Y-m-d H:i:s');

        //settaggio parametri per visualizzazione errori PHP
        if ($this->Debug == 1) {
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            error_reporting(E_ALL);
        }
    }

    public function aggiornaTm()
    {
        $Now = new DateTime('now');
        $this->TmNow = $Now->format('Y-m-d H:i:s');
    }

    public function getTm(): string
    {
        return $this->TmNow;
    }

}

?>