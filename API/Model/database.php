<?php

include_once ("../Config/API_Config.php");

class Database
{
    private $Server = '';
    private $User = '';
    private $Password = '';
    private $Database = '';
    private $Connessione;
    private $connected = false;

    public function __construct($Server, $User, $Password, $Database)
    {
        $this->Server = $Server;
        $this->User = $User;
        $this->Password = $Password;
        $this->Database = $Database;
    }

    public function Connetti()
    {
        if (!$this->connected) {
            //Connessione al database Mysql
            $Connessione = new mysqli($this->Server, $this->User, $this->Password, $this->Database);
            // Verifica della connessione
            if ($Connessione->connect_error) {
                die("Connessione fallita: " . $Connessione->connect_error);
            }
        }
    }

    public function Disconnetti()
    {
        $this->__destruct();
    }

    public function __destruct()
    {
        if ($this->connected) {
            $this->Connessione->close();
        }
    }




}


?>