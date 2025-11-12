<?php

include_once("./Config/API_Config_obj.php");

class GestioneMovimentiConti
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

    public function nuovoConto(string $Conto, string $Intestatario)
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

    public function eliminaMovimento(string $ID)
    {
        //Preparazione Query di aggiornamento
        $Query = $this->DbConn->prepare("DELETE FROM TB_MovimentiConti WHERE ID = ?;");
        $Query->bind_param("i", $ID);

        $Query1 = $this->DbConn->prepare("DELETE FROM TB_AssMovimentiSpese WHERE Movimento = ?;");
        $Query1->bind_param("i", $ID);

        //avvio transazione
        $this->DbConn->begin_transaction();

        try {
            //Esecuzione query
            $Query->execute();
            //Esecuzione query1
            $Query1->execute();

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

    public function listaMovimenti(int $IdConto, int $ID = null)
    {
        //Preparazione Query
        if (isset($ID)) {
            $Query = $this->DbConn->prepare("SELECT ID, Conto, IdConto, DataRegistrazione, DataValuta, Descrizione,
                                                            Importo, Stipendio, TmInsert, TmUpdate from V_MovimentiConti 
                                                    WHERE ID = ? AND IdConto = ? ORDER BY DataValuta DESC , DataRegistrazione DESC, ID ASC");
            $Query->bind_param("ii", $ID, $IdConto);
        } else {
            $Query = $this->DbConn->prepare("SELECT ID, Conto, IdConto, DataRegistrazione, DataValuta, Descrizione,
                                                            Importo, Stipendio, TmInsert, TmUpdate from V_MovimentiConti 
                                                    WHERE IdConto = ? ORDER BY DataValuta DESC , DataRegistrazione DESC, ID ASC");
            $Query->bind_param("i", $IdConto);
        }

        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $Movimento = [
            'ID' => '',
            'Conto' => '',
            'IdConto' => '',
            'DataRegistrazione' => '',
            'DataValuta' => '',
            'Descrizione' => '',
            'Importo' => '',
            'Stipendio' => '',
            'TmInsert' => '',
            'TmUpdate' => ''
        ];
        $listaMovimenti = [];

        $Query->bind_result(
            $Movimento['ID'],
            $Movimento['Conto'],
            $Movimento['IdConto'],
            $Movimento['DataRegistrazione'],
            $Movimento['DataValuta'],
            $Movimento['Descrizione'],
            $Movimento['Importo'],
            $Movimento['Stipendio'],
            $Movimento['TmInsert'],
            $Movimento['TmUpdate']
        );

        //estraggo risultati
        while ($Query->fetch()) {
            $listaMovimenti[] = [
                'ID' => $Movimento['ID'],
                'Conto' => $Movimento['Conto'],
                'IdConto' => $Movimento['IdConto'],
                'DataRegistrazione' => $Movimento['DataRegistrazione'],
                'DataValuta' => $Movimento['DataValuta'],
                'Descrizione' => $Movimento['Descrizione'],
                'Importo' => $Movimento['Importo'],
                'Stipendio' => $Movimento['Stipendio'],
                'TmInsert' => $Movimento['TmInsert'],
                'TmUpdate' => $Movimento['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaMovimenti) == 0) {
            return null;
        } else {
            return $listaMovimenti;
        }

    }

    public function listaSpeseAssociate(int $ID)
    {
        //Preparazione Query

        $Query = $this->DbConn->prepare("SELECT ID, Movimento, Spesa, Importo, Nota, TmInsert, TmUpdate from V_AssMovimentiSpese 
                                                    WHERE Movimento = ? ORDER BY ID ASC");
        $Query->bind_param("i", $ID);


        //Esecuzione query
        $Query->execute();

        //inizializzazione struttura di risposta
        $SpesaAssociata = [
            'ID' => '',
            'Movimento' => '',
            'Spesa' => '',
            'Importo' => '',
            'Nota' => '',
            'TmInsert' => '',
            'TmUpdate' => ''
        ];
        $listaSpeseAssociate = [];

        $Query->bind_result(
            $SpesaAssociata['ID'],
            $SpesaAssociata['Movimento'],
            $SpesaAssociata['Spesa'],
            $SpesaAssociata['Importo'],
            $SpesaAssociata['Nota'],
            $SpesaAssociata['TmInsert'],
            $SpesaAssociata['TmUpdate']
        );

        //estraggo risultati
        while ($Query->fetch()) {
            $listaSpeseAssociate[] = [
                'ID' => $SpesaAssociata['ID'],
                'Movimento' => $SpesaAssociata['Movimento'],
                'Spesa' => $SpesaAssociata['Spesa'],
                'Importo' => $SpesaAssociata['Importo'],
                'Nota' => $SpesaAssociata['Nota'],
                'TmInsert' => $SpesaAssociata['TmInsert'],
                'TmUpdate' => $SpesaAssociata['TmUpdate']
            ];
        }

        $Query->close();

        if (count($listaSpeseAssociate) == 0) {
            return $listaSpeseAssociate;
        } else {
            return $listaSpeseAssociate;
        }

    }

    public function importaMovimenti(string $IdConto, string $File)
    {
        //echo 'Apro File<br>';
        // Aprire il file
        if (($handle = fopen($File, "r")) !== FALSE) {
            //echo 'File Aperto<br>';
            $header = fgetcsv($handle, 1000, ";"); // Leggere l'intestazione e verificarla
            $expected_header = ["Data Registrazione", "Data valuta", "Descrizione", "Importo (EUR)", ""];
            if ($header != $expected_header) {
                //echo json_encode($expected_header).'<br>';
                //echo json_encode($header).'<br>';
                //echo 'Header Errato<br>';
                return false;
            }

            //avvio transazione
            $this->DbConn->begin_transaction();
            //echo 'Transazione Aperta<br>';

            while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {

                // Pulizia e validazione dei dati
                $DataRegistrazione = DateTime::createFromFormat('d.m.Y', trim($data[0]));
                $DataValuta = DateTime::createFromFormat('d.m.Y', trim($data[1]));
                $Descrizione = trim($data[2]);
                $Descrizione = preg_replace('/\s+/', ' ', $Descrizione);
                $Importo = str_replace(",", ".", str_replace(".", "", trim($data[3]))); // Pulizia caratteri extra

                if (!$DataRegistrazione || !$DataValuta || !is_numeric($Importo)) {
                    //echo 'Errore Parametri<br>';
                    //echo $DataRegistrazione->format('Y-m-d').'<br>';
                    //echo $DataValuta->format('Y-m-d').'<br>';
                    //echo $Importo.'<br>';
                    return false;
                }

                // Formattazione dati per MySQL
                $DataRegistrazione = $DataRegistrazione->format('Y-m-d');
                $DataValuta = $DataValuta->format('Y-m-d');

                // Query di inserimento
                $stmt = $this->DbConn->prepare("INSERT INTO TB_MovimentiConti (Conto, DataRegistrazione, DataValuta, Descrizione, Importo) 
                                                        VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("isssd", $IdConto, $DataRegistrazione, $DataValuta, $Descrizione, $Importo);

                if (!$stmt->execute()) {
                    $this->DbConn->rollback();
                    return false;
                }
            }

            $this->DbConn->commit();

            fclose($handle);

            return true;
        }

        return false;
    }

    public function associaSpese(int $IdMovimento, array $SpeseDaAssociare)
    {
        //avvio transazione
        $this->DbConn->begin_transaction();
        //echo 'Transazione Aperta<br>';

        //eliminazione preventiva spese precedentemente associate
        $stmt = $this->DbConn->prepare("DELETE FROM TB_AssMovimentiSpese WHERE Movimento = ?");
        $stmt->bind_param("i", $IdMovimento);

        if (!$stmt->execute()) {
            $this->DbConn->rollback();
            return false;
        }

        //inserimento Spese
        foreach ($SpeseDaAssociare as $Spesa) {

            $stmt = $this->DbConn->prepare("INSERT INTO TB_AssMovimentiSpese (Movimento, Spesa, Importo, Nota) VALUES (?,?,?,?)");
            $stmt->bind_param("iids", $IdMovimento, $Spesa['Spesa'], $Spesa['Importo'], $Spesa['Nota']);

            if (!$stmt->execute()) {
                $this->DbConn->rollback();
                return false;
            }

        }


        $this->DbConn->commit();



        return true;

    }



    public function esisteID(string $ID)
    {
        //Preparazione Query
        $Query = $this->DbConn->prepare("SELECT ID from TB_MovimentiConti where ID = ?");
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