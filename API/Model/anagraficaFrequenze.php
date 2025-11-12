<?php

include_once ("./Config/API_Config_obj.php");

class AnagraficaFrequenze
{

    private $DbConn = null;
    private $ConfigObj = null;

    public function __construct()
    {
        $this->ConfigObj = new API_Config();
        $this->DbConn = new mysqli(
            $this->ConfigObj->MySQL_Servername,
            $this->ConfigObj->MySQL_Username,
            $this->ConfigObj->MySQL_Password,
            $this->ConfigObj->MySQL_DbName
        );

    }

    public function __destruct()
    {
        $this->DbConn->close();
    }

    public function ready()
    {
        // Verifica della connessione
        if ($this->DbConn->connect_error) {
            return false;
        } else {
            return true;
        }
    }

    public function listaFrequenze(int $ID = null)
    {
        //Preparazione Query
        if (isset($ID)) {
            $Query = $this->DbConn->prepare("SELECT ID, Frequenza, PagamentiAnnui, TmInsert, Tmupdate from TB_Frequenze
                                                                WHERE ID = ? ORDER BY ID ASC");
            $Query->bind_param("i", $ID);
        } else {
            $Query = $this->DbConn->prepare("SELECT ID, Frequenza, PagamentiAnnui, TmInsert, Tmupdate from TB_Frequenze
                                                    ORDER BY ID ASC");
        }

        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $Frequenza = [
            'ID' => '',
            'Frequenza' => '',
            'PagamentiAnnui' => '',
            'TmInsert' => '',
            'Tmupdate' => ''
        ];
        $listaFrequenze = [];

        $Query->bind_result($Frequenza['ID'], $Frequenza['Frequenza'], $Frequenza['PagamentiAnnui'], $Frequenza['TmInsert'], $Frequenza['TmUpdate']);

        //estraggo risultati
        while ($Query->fetch()) {
            $listaFrequenze[] = [
                'ID' => $Frequenza['ID'],
                'Frequenza' => $Frequenza['Frequenza'],
                'PagamentiAnnui' => $Frequenza['PagamentiAnnui'],
                'TmInsert' => $Frequenza['TmInsert'],
                'TmUpdate' => $Frequenza['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaFrequenze) == 0) {
            return null;
        } else {
            return $listaFrequenze;
        }

    }

    public function esisteID(string $ID)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Frequenze where ID = ?");
        $Query->bind_param("i", $ID);

        //Esecuzione query
        $Query->execute();

        $ID = null;

        //estraggo risultato
        $Query->bind_result($ID);

        if ($Query->fetch()) {
            $Query->close();
            return true;
        } else {
            $Query->close();
            return false;
        }

    }

}

?>