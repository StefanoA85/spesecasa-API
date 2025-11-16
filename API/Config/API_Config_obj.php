<?php

class API_Config
{

    //timestamp esecuzione script
    private $TmNow = null;

    public function __construct()
    {
        //acquisizione variabili ambiente
        require __DIR__ . '/../../vendor/autoload.php';
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../'); 
        $dotenv->load();

        //set fuso orario
        date_default_timezone_set('Europe/Rome');
        //inizializzazione Timestamp
        $this->aggiornaTm();

        //settaggio parametri per visualizzazione errori PHP
        if ($_ENV['TEST_ENVIRONMENT'] == 1) {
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