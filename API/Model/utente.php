<?php

include_once ("./Config/API_Config_obj.php");

class utente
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

    public function tokenEsistente(string $Token): bool
    {
        //Preparazione Query per verificare il token d'accesso non è già stato usato
        $Query = $this->DbConn->prepare("SELECT 1 as TokenEsistente FROM TB_Login where AccessToken = ?");
        $Query->bind_param("s", $AccessToken);
        $Query->execute();

        //inizializzazione variabile
        $Esistente = false;
        $TokenEsistente = '';

        // Leggi i risultati
        $Query->bind_result($TokenEsistente);



        //se la query ha estratto almeno una riga
        //significa che il token è già stato utilizzato
        while ($Query->fetch()) {
            if ($TokenEsistente == 1) {
                $Esistente = true;
            }
        }

        // Chiudo il resultset
        $Query->close();

        return $Esistente;
    }

    public function utenteAutorizzato(string $Utente): bool
    {
        //Preparazione Query per verificare se l'utente è abilitato al login
        $Query = $this->DbConn->prepare("SELECT IdUtente as IdUtente FROM TB_Users where Utente = ? and Login = 1");
        $Query->bind_param("s", $Utente);
        $Query->execute();

        //inizializzazione variabile
        $LoginAutorizzato = FALSE;
        $IdUtente = '';

        // Leggi i risultati
        $Query->bind_result($IdUtente);

        //se la query ha estratto almeno una riga
        //significa che l'utente è abilitato
        while ($Query->fetch()) {
            if ($IdUtente > 0) {
                $LoginAutorizzato = TRUE;
            }
        }

        // Chiudo il resultset
        $Query->close();

        return $LoginAutorizzato;
    }

    public function registraAccesso(string $AccessToken, string $Email, string $Nome, string $Cognome): bool
    {
        //registro token e relative info utente nel database
        $Query = $this->DbConn->prepare("INSERT INTO TB_Login (AccessToken, User, Nome, Cognome, TmLogin, TmUltimaOperazione) VALUES (?,?,?,?,?,?);");
        $TmNow = $this->ConfigObj->getTm();
        $Query->bind_param("ssssss", $AccessToken, $Email, $Nome, $Cognome, $TmNow, $TmNow);

        try {
            //se l'insert è avenuta con sucesso 
            if ($Query->execute()) {
                $Query->close();
                return true;
            } else {
                return false;
            }
        } catch (mysqli_sql_exception $exception) {
            return false;
        }

    }

    public function tokenValido(string $Token): bool
    {
        //Preparazione Query per verificare la validità del token
        $Query = $this->DbConn->prepare("SELECT AccessToken from TB_Login where AccessToken = ? and TIMESTAMPDIFF(MINUTE,TmUltimaOperazione,CURRENT_TIMESTAMP) <= ?;");
        $Query->bind_param("si", $Token, $this->ConfigObj->LogonTimeout);
        if (!$Query->execute()) {
            return false;
        }

        //inizializzazione valiabili
        $AccessToken = '';
        $TokenValido = FALSE;

        // Leggi i risultati
        $Query->bind_result($AccessToken);

        //se la query ha restituito almeno una riga il token è valido
        while ($Query->fetch()) {
            if ($Token == $AccessToken) {
                $TokenValido = TRUE;
            }
        }

        return $TokenValido;
    }

    public function estraiInfoUtente(string $Token): array|null
    {
        //Preparazione Query per verificare la validità del token
        $Query = $this->DbConn->prepare("SELECT AccessToken, User, Nome, Cognome from TB_Login where AccessToken = ? and TIMESTAMPDIFF(MINUTE,TmUltimaOperazione,CURRENT_TIMESTAMP) <= ?;");
        $Query->bind_param("si", $Token, $this->ConfigObj->LogonTimeout);
        if (!$Query->execute()) {
            return null;
        }

        //inizializzazione variabili
        $AccessToken = '';
        $User = '';
        $Nome = '';
        $Cognome = '';
        $InfoRecuperate = false;

        $InfoUtente = [
            'Tkn' => '',
            'Nome' => '',
            'Cognome' => '',
            'Email' => ''
        ];

        // Leggi i risultati
        $Query->bind_result($AccessToken, $User, $Nome, $Cognome);

        //estraggo valori
        while ($Query->fetch()) {
            if ($Token == $AccessToken) {
                $InfoUtente['Tkn'] = $AccessToken;
                $InfoUtente['Nome'] = $Nome;
                $InfoUtente['Cognome'] = $Cognome;
                $InfoUtente['Email'] = $User;
                $InfoRecuperate = true;
            }
        }

        if ($InfoRecuperate) {
            return $InfoUtente;
        }

        return null;

    }

}

