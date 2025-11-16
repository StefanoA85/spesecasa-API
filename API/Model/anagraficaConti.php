<?php

include_once("./Config/API_Config_obj.php");

class AnagraficaConti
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

    public function nuovoConto(string $Conto, string $Intestatario): conto|null
    {
        //Preparazione Query di inserimento
        $Query = $this->DbConn->prepare("INSERT INTO TB_Conti 
                                            (Conto, Intestatario)
                                         VALUES (?,?);");
        $Query->bind_param("ss", $Conto, $Intestatario);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                Intestatario,
                                                Conto,
                                                TmInsert,
                                                TmUpdate
                                             FROM
                                                 (
                                                     SELECT
                                                         *,
                                                         ROW_NUMBER() OVER (
                                                             PARTITION BY INTESTATARIO,
                                                             CONTO
                                                             ORDER BY
                                                                 ID DESC
                                                         ) AS NumeroChiave
                                                     FROM
                                                         TB_Conti
                                                     WHERE
                                                         1 = 1
                                                         AND CONTO = ?
                                                         AND INTESTATARIO = ?
                                                 ) AS DATI
                                             WHERE
                                                NumeroChiave = 1");
            $Query->bind_param("ss", $Conto, $Intestatario);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Conto = [
                'ID' => '',
                'Conto' => '',
                'Intestatario' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            $Conto = new Conto(0,"","",0,"","");

            //estraggo risultato
            $Query->bind_result($Conto->ID, $Conto->Intestatario, $Conto->Conto, $Conto->TmInsert, $Conto->TmUpdate);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return null;
        }

        return $Conto;

    }

    public function aggiornaConto(string $ID, string $Conto, string $Intestatario)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("UPDATE TB_Conti 
                                            SET Conto = ?, Intestatario = ?, TmUpdate = CURRENT_TIMESTAMP
                                         WHERE ID = ?;");
        $Query->bind_param("ssi", $Conto, $Intestatario, $ID);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                Intestatario,
                                                Conto,
                                                TmInsert,
                                                TmUpdate
                                             FROM TB_Conti
                                                WHERE
                                                1 = 1
                                                AND ID = ?");
            $Query->bind_param("i", $ID);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Conto = [
                'ID' => '',
                'Conto' => '',
                'Intestatario' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            //estraggo risultato
            $Query->bind_result($Conto['ID'], $Conto['Intestatario'], $Conto['Conto'], $Conto['TmInsert'], $Conto['TmUpdate']);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return null;
        }

        return $Conto;

    }

    public function eliminaConto(string $ID)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("DELETE FROM TB_Conti WHERE ID = ?;");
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

    public function getIdConto(string $Conto)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Conti where Conto = ?");
        $Query->bind_param("s", $Conto);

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

    public function listaConti(int|null $ID = null)
    {
        //Preparazione Query
        if (isset($ID)) {
            $Query = $this->DbConn->prepare("SELECT ID, Intestatario, Conto, Saldo, TmInsert, TmUpdate from V_Conti 
                                                    WHERE ID = ? ORDER BY ID ASC");
            $Query->bind_param("i", $ID);
        } else {
            $Query = $this->DbConn->prepare("SELECT ID, Intestatario, Conto, Saldo, TmInsert, TmUpdate from V_Conti ORDER BY ID ASC");
        }

        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $Conto = [
            'ID' => '',
            'Conto' => '',
            'Intestatario' => '',
            'Saldo' => '',
            'TmInsert' => '',
            'TmUpdate' => ''
        ];
        $listaConti = [];

        $Query->bind_result($Conto['ID'], $Conto['Intestatario'], $Conto['Conto'], $Conto['Saldo'], $Conto['TmInsert'], $Conto['TmUpdate']);

        //estraggo risultati
        while ($Query->fetch()) {
            $listaConti[] = [
                'ID' => $Conto['ID'],
                'Conto' => $Conto['Conto'],
                'Intestatario' => $Conto['Intestatario'],
                'Saldo' => $Conto['Saldo'],
                'TmInsert' => $Conto['TmInsert'],
                'TmUpdate' => $Conto['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaConti) == 0) {
            return $listaConti;
        } else {
            return $listaConti;
        }

    }

    public function esisteID(string $ID)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Conti where ID = ?");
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