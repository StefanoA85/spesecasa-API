# spesecasa-API

Le API di BackEnd sono sviluppate in PHP e sono descritte in seguito.
Tutte le a pi quando comunicano con il front end restituiscono i dati in formato JSON.

Repository → https://bitbucket.org/sapersonale/scbackend/

Il test delle api è effettuato tramite il tool ApiDog https://app.apidog.com/project/516189

------------------------------------

## Database
Le API PHP si poggiano su un database Mysql.
Tutte le interazioni di scrittura con il database devono essere poste sotto transazione.

PHP&MySQL gestione transazioni

------------------------------------

## Token
Tutte le API del backend hanno necessità di un Token in ingresso per verificare la validità della sessione: 
Se il Token è valido (registrato nella tabella TB_Login e inattivo da meno di 5 minuti) la sessione risulta valida. 
Altrimenti l’API restituirà errore.
