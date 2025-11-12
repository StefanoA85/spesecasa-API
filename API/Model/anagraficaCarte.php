<?php

include_once ("./Config/API_Config_obj.php");

class AnagraficaCarte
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

    public function nuovaCarta(string $Carta, int $Conto)
    {
        //Preparazione Query di inserimento
        $Query = $this->DbConn->prepare("INSERT INTO TB_Carte 
                                            (Carta, Conto)
                                         VALUES (?,?);");
        $Query->bind_param("si", $Carta, $Conto);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                Carta,
                                                Conto,
                                                TmInsert,
                                                TmUpdate
                                             FROM
                                                 (
                                                     SELECT
                                                         *,
                                                         ROW_NUMBER() OVER (
                                                             PARTITION BY CARTA,
                                                             CONTO
                                                             ORDER BY
                                                                 ID DESC
                                                         ) AS NumeroChiave
                                                     FROM
                                                         TB_Carte
                                                     WHERE
                                                         1 = 1
                                                         AND CARTA = ?
                                                         AND CONTO = ?
                                                 ) AS DATI
                                             WHERE
                                                NumeroChiave = 1");
            $Query->bind_param("si", $Carta, $Conto);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Carta = [
                'ID' => '',
                'Carta' => '',
                'Conto' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            //estraggo risultato
            $Query->bind_result($Carta['ID'], $Carta['Carta'], $Carta['Conto'], $Carta['TmInsert'], $Carta['TmUpdate']);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            //echo $exception;
            return null;
        }

        return $Carta;

    }

    public function aggiornaCarta(int $ID, string $Carta, int $Conto)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("UPDATE TB_Carte
                                            SET Carta = ?, Conto = ?, TmUpdate = CURRENT_TIMESTAMP
                                         WHERE ID = ?;");
        $Query->bind_param("sii", $Carta, $Conto, $ID);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();

            //preparo query per recupero info inserite
            $Query = $this->DbConn->prepare("SELECT
                                                ID,
                                                Carta,
                                                Conto,
                                                TmInsert,
                                                TmUpdate
                                             FROM TB_Carte
                                                WHERE
                                                1 = 1
                                                AND ID = ?");
            $Query->bind_param("i", $ID);
            //eseguo la query
            $Query->execute();

            //inizializzazione struttura di risposta
            $Carta = [
                'ID' => '',
                'Carta' => '',
                'Conto' => '',
                'TmInsert' => '',
                'TmUpdate' => ''
            ];

            //estraggo risultato
            $Query->bind_result($Carta['ID'], $Carta['Carta'], $Carta['Conto'], $Carta['TmInsert'], $Carta['TmUpdate']);
            $Query->fetch();

            //chiudo il resultset
            $Query->close();

            $this->DbConn->commit();

        } catch (mysqli_sql_exception $exception) {
            $this->DbConn->rollback();
            return null;
        }

        return $Carta;

    }

    public function eliminaCarta(string $ID)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("DELETE FROM TB_Carte WHERE ID = ?;");
        $Query->bind_param("i", $ID);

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

    public function getIdCarta(string $Carta)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Carte where Carta = ?");
        $Query->bind_param("s", $Carta);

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

    public function listaCarte(int $ID = null)
    {
        //Preparazione Query
        if (isset($ID)) {
            $Query = $this->DbConn->prepare("SELECT ID, Carta, IdConto, Conto, TmInsert, TmUpdate from V_Carte
                                                    WHERE ID = ? ORDER BY ID ASC");
            $Query->bind_param("i", $ID);
        } else {
            $Query = $this->DbConn->prepare("SELECT ID, Carta, IdConto, Conto, TmInsert, TmUpdate from V_Carte
                                                    ORDER BY ID ASC");
        }

        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $Carta = [
            'ID' => '',
            'Carta' => '',
            'IdConto' => '',
            'Conto' => '',
            'TmInsert' => '',
            'TmUpdate' => ''
        ];
        $listaCarte = [];

        $Query->bind_result($Carta['ID'], $Carta['Carta'], $Carta['IdConto'], $Carta['Conto'], $Carta['TmInsert'], $Carta['TmUpdate']);

        //estraggo risultati
        while ($Query->fetch()) {
            $listaCarte[] = [
                'ID' => $Carta['ID'],
                'Carta' => $Carta['Carta'],
                'IdConto' => $Carta['IdConto'],
                'Conto' => $Carta['Conto'],
                'TmInsert' => $Carta['TmInsert'],
                'TmUpdate' => $Carta['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaCarte) == 0) {
            return $listaCarte;
        } else {
            return $listaCarte;
        }

    }

    public function esisteID(string $ID)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_Carte where ID = ?");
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