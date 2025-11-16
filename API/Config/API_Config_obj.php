<?php

class API_Config
{
    //Se si e' in fase di debug
    public $Debug;
    //Timeout logon in minuti
    public $LogonTimeout;
    //Se bypassare la validita' del Token
    public $BypassToken;
    //Parametri connessione al database MySQL
    public $MySQL_Servername;
    public $MySQL_Username;
    public $MySQL_Password;
    public $MySQL_DbName;
    //Parametri Client Google
    public $ClientId;
    public $ClientSecret;
    public $RedirectUri;
    public $TargetUrl;
    //timestamp esecuzione script
    private $TmNow = null;

    public function __construct()
    {
        //acquisizione variabili ambiente
        require __DIR__ . '/../../vendor/autoload.php';
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->load();

        if (isset($_ENV['TEST_ENVIRONMENT'])) {
            $this->Debug = $_ENV['TEST_ENVIRONMENT'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['LOGON_TIMEOUT'])) {
            $this->LogonTimeout = $_ENV['LOGON_TIMEOUT'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['BYPASS_TOKEN'])) {
            $this->BypassToken = $_ENV['BYPASS_TOKEN'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['SQL_SERVERNAME'])) {
            $this->MySQL_Servername = $_ENV['SQL_SERVERNAME'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['SQL_USERNAME'])) {
            $this->MySQL_Username = $_ENV['SQL_USERNAME'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['SQL_PASSWORD'])) {
            $this->MySQL_Password = $_ENV['SQL_PASSWORD'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['SQL_DBNAME'])) {
            $this->MySQL_DbName = $_ENV['SQL_DBNAME'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['GOOGLE_CLIENTID'])) {
            $this->ClientId = $_ENV['GOOGLE_CLIENTID'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['GOOGLE_CLIENTSECRET'])) {
            $this->ClientSecret = $_ENV['GOOGLE_CLIENTSECRET'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['GOOGLE_REDIRECTURI'])) {
            $this->RedirectUri = $_ENV['GOOGLE_REDIRECTURI'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        if (isset($_ENV['GOOGLE_TARGETURL'])) {
            $this->TargetUrl = $_ENV['GOOGLE_TARGETURL'];
        } else {
            throw new Exception("Errore acquisizione variabili d'ambiente");
        }

        //set fuso orario
        date_default_timezone_set('Europe/Rome');
        //inizializzazione Timestamp
        $this->aggiornaTm();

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

    public function getTestEnv(): string
    {
        return $_ENV['TEST_ENVIRONMENT'];
    }

}

?>