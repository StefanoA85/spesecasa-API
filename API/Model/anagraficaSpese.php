<?php

include_once ("./Config/API_Config_obj.php");

class AnagraficaSpese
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

    public function nuovaSpesa(string $DescSpesa, int $Frequenza, int $Attivo, float $ImportoPagamento, int $SpesaCartaCredito)
    {
        //Preparazione Query di inserimento
        $Query = $this->DbConn->prepare("INSERT INTO TB_Spese 
                                            (DescSpesa, Frequenza, Attivo, ImportoPagamento, SpesaCartaCredito)
                                         VALUES (?,?,?,?,?);");
        $Query->bind_param("siidi", $DescSpesa, $Frequenza, $Attivo, $ImportoPagamento, $SpesaCartaCredito);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                DescSpesa,
                                                Frequenza,
                                                Attivo,
                                                ImportoPagamento,
                                                SpesaCartaCredito,
                                                TmInsert,
                                                TmUpdate
                                             FROM
                                                 (
                                                     SELECT
                                                         *,
                                                         ROW_NUMBER() OVER (
                                                             PARTITION BY DescSpesa
                                                             ORDER BY
                                                                 ID DESC
                                                         ) AS NumeroChiave
                                                     FROM
                                                         TB_Spese
                                                     WHERE
                                                         1 = 1
                                                         and DescSpesa = ?
                                                         and Frequenza = ?
                                                         and Attivo = ?
                                                         and ImportoPagamento = ?
                                                         and SpesaCartaCredito = ?
                                                 ) AS DATI
                                             WHERE
                                                NumeroChiave = 1");
            $Query->bind_param("siidi", $DescSpesa, $Frequenza, $Attivo, $ImportoPagamento, $SpesaCartaCredito);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Spesa = [
                'ID' => '',
                'DescSpesa' => '',
                'Frequenza' => '',
                'Attivo' => '',
                'ImportoPagamento' => '',
                'SpesaCartaCredito' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            //estraggo risultato
            $Query->bind_result($Spesa['ID'],$Spesa['DescSpesa'],$Spesa['Frequenza'],$Spesa['Attivo'],$Spesa['ImportoPagamento'],$Spesa['SpesaCartaCredito'],$Spesa['TmInsert'],$Spesa['TmUpdate']);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return null;
        }

        return $Spesa;

    }

    public function aggiornaSpesa(int $ID, string $DescSpesa, int $Frequenza, int $Attivo, float $ImportoPagamento, int $SpesaCartaCredito)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("UPDATE TB_Spese 
                                            SET DescSpesa = ?, Frequenza = ?, Attivo = ?, ImportoPagamento = ?, SpesaCartaCredito = ?, TmUpdate = CURRENT_TIMESTAMP
                                         WHERE ID = ?;");
        $Query->bind_param("siidii", $DescSpesa, $Frequenza, $Attivo, $ImportoPagamento, $SpesaCartaCredito, $ID);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                DescSpesa,
                                                Frequenza,
                                                Attivo,
                                                ImportoPagamento,
                                                SpesaCartaCredito,
                                                TmInsert,
                                                TmUpdate
                                             FROM
                                                 (
                                                     SELECT
                                                         *,
                                                         ROW_NUMBER() OVER (
                                                             PARTITION BY DescSpesa
                                                             ORDER BY
                                                                 ID DESC
                                                         ) AS NumeroChiave
                                                     FROM
                                                         TB_Spese
                                                     WHERE
                                                         1 = 1
                                                         and DescSpesa = ?
                                                         and Frequenza = ?
                                                         and Attivo = ?
                                                         and ImportoPagamento = ?
                                                         and SpesaCartaCredito = ?
                                                 ) AS DATI
                                             WHERE
                                                NumeroChiave = 1");
            $Query->bind_param("siidi", $DescSpesa, $Frequenza, $Attivo, $ImportoPagamento, $SpesaCartaCredito);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Spesa = [
                'ID' => '',
                'DescSpesa' => '',
                'Frequenza' => '',
                'Attivo' => '',
                'ImportoPagamento' => '',
                'SpesaCartaCredito' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            //estraggo risultato
            $Query->bind_result($Spesa['ID'],$Spesa['DescSpesa'],$Spesa['Frequenza'],$Spesa['Attivo'],$Spesa['ImportoPagamento'],$Spesa['SpesaCartaCredito'],$Spesa['TmInsert'],$Spesa['TmUpdate']);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return null;
        }

        return $Spesa;

    }

    public function eliminaSpesa(string $ID)
    {
        //Preparazione Query di eliminazio
        $Query = $this->DbConn->prepare("DELETE FROM TB_Spese WHERE ID = ?;");
        $Query->bind_param("s", $ID);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return false;
        }

        return true;

    }

    public function getIdSpesa(string $DescSpesa)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Spese where DescSpesa = ?");
        $Query->bind_param("s", $DescSpesa);

        //Esecuzione query
        $Query->execute();

        $ID = null;

        //estraggo risultato
        $Query->bind_result($ID);

        if ($Query->fetch()) {
            $Query->close();
            return $ID;
        } else {
            $Query->close();
            return null;
        }

    }

    public function listaSpese(int $ID = null)
    {
        //Preparazione Query
        if (isset($ID)) {
            $Query = $this->DbConn->prepare("SELECT ID,DescSpesa,IdFrequenza,Frequenza,Attivo,
                                                ImportoPagamento,BudgetMensile,SpesaCartaCredito,Saldo,
                                                TmInsert,TmUpdate from V_Spese 
                                                    WHERE ID = ? ORDER BY ID ASC");
            $Query->bind_param("i", $ID);
        } else {
            $Query = $this->DbConn->prepare("SELECT ID,DescSpesa,IdFrequenza,Frequenza,Attivo,
                                                ImportoPagamento,BudgetMensile,SpesaCartaCredito,Saldo,
                                                TmInsert,TmUpdate from V_Spese ORDER BY ID ASC");
        }

        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $Spesa = [
            'ID' => '',
            'DescSpesa' => '',
            'IdFrequenza' => '',
            'Frequenza' => '',
            'Attivo' => '',
            'ImportoPagamento' => '',
            'BudgetMensile' => '',
            'SpesaCartaCredito' => '',
            'Saldo' => '',
            'TmInsert' => '',
            'TmUpdate' => ''
        ];
        $listaSpese = [];

        $Query->bind_result($Spesa['ID'],$Spesa['DescSpesa'],$Spesa['IdFrequenza'],$Spesa['Frequenza'],
                                $Spesa['Attivo'],$Spesa['ImportoPagamento'],$Spesa['BudgetMensile'],$Spesa['SpesaCartaCredito'],$Spesa['Saldo'],
                                $Spesa['TmInsert'],$Spesa['TmUpdate']);
            
        //estraggo risultati
        while ($Query->fetch()) {
            $listaSpese[] = [
                'ID' => $Spesa['ID'],
                'DescSpesa' => $Spesa['DescSpesa'],
                'IdFrequenza' => $Spesa['IdFrequenza'],
                'Frequenza' => $Spesa['Frequenza'],
                'Attivo' => $Spesa['Attivo'],
                'ImportoPagamento' => $Spesa['ImportoPagamento'],
                'BudgetMensile' => $Spesa['BudgetMensile'],
                'SpesaCartaCredito' => $Spesa['SpesaCartaCredito'],
                'Saldo' => $Spesa['Saldo'],
                'TmInsert' => $Spesa['TmInsert'],
                'TmUpdate' => $Spesa['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaSpese) == 0) {
            return $listaSpese;
        } else {
            return $listaSpese;
        }

    }

    public function esisteID(string $ID)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Spese where ID = ?");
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

    public function esisteSpesaCC(string $IdDaEscludere = null)
    {

        if (!isset($IdDaEscludere)) {
            $IdDaEscludere = -1;
        }

        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Spese where SpesaCartaCredito = 1 and ID <> ?");
        $Query->bind_param("i", $IdDaEscludere);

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