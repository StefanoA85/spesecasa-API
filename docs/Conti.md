# Gestione Anagrafica Conti

## Script:

```bash
/API/conti.php
```

## Parametri Input:

L’API si aspetta un JSON trasmesso con metodo POST:

```json
{
  "Token": "XXXXX",
  "Azione": "XXXXX",
  "ID": "XXXXX",
  "Intestatario": "XXXXX",
  "Conto": NN
}
```

## JSON Restituito:

```json
{
  "dati":[
          {
            "RC": "XXXXX",
            "DesRC": "XXXXX",
            "Conti": [
                      {
                      "ID": NN,
                      "Conto": "XXXXXXXX",
                      "Intestatario": "XXXXX",
                      "TmInsert": "YYYY-MM-DD HH:MM:SS",
                      "TmUpdate": "YYYY-MM-DD HH:MM:SS"
                      },
                      {
                      "ID": NN,
                      "Conto": "XXXXX",
                      "Intestatario": "XXXXX",
                      "TmInsert": "YYYY-MM-DD HH:MM:SS",
                      "TmUpdate": "YYYY-MM-DD HH:MM:SS"
                      },
                      .....            
            ]
          }
        ]
}
```

## Operazioni:
Lo script accetta diverse configurazioni dei parametri in input. Per tutte le configurazioni il parametro Token è comune, e permette la verifica della bontà della sessione

[Token BackEnd](./Backend.md##Token)

### FlowChart Parte Comune:

```mermaid
flowchart TB

    dec1{"Parametri Validi?"}
    dec2{"TOKEN valido?"}
    dec3{"Azione valida?"}

    act1["Estrai Parametri JSON POST"]
    act2["Esegue azione richiesta"]

    err1["Restituisce PARAMETRI_MANCANTI"]
    err2["Restituisce TOKEN_NON_VALIDO"]
    err3["Restituisce AZIONE_SCONOSCIUTA"]


    act1 --> dec1
    dec1 -- Si --> dec2
    dec1 -- No --> err1
    dec2 -- No --> err2
    dec2 -- Si --> dec3
    dec3 -- No --> err3
    dec3 -- Si --> act2


    style err1 stroke:#D50000
    style err2 stroke:#D50000
    style err3 stroke:#D50000
    style act2 stroke:#00C853
```


### Azione: INS
Con l’azione INS viene effettuata una richiesta di inserimento di un nuovo conto in anagrafica.
* Per portare a termine l’operazione è obbligatorio fornire:
Token valido
* Conto (nome conto) non vuoto
* Intestatario non vuoto

**Parametri Necessari:**
* Conto
* Intestatario

Lo script inserisce un nuovo conto nella tabella con il seguente mapping:

* ID → generato dinamicamente dal database
* Intestatario → Intestatario
* Conto → Conto
* TmInsert → timestamp di inserimento
* TmUpdate → timestamp di inserimento

Al termine dell’operazione lo script restituisce in output il JSON compilato con i dati del conto appena inserito.

#### FlowChart INS

```mermaid
flowchart TB

    dec1{"Parametri necessari presenti e valorizzat?"}
    dec2{"AnagraficaConti funzionante?"}
    dec3{"Conto già Esistente?"}
    dec4{"Nuovo conto creato?"}

    act1["Inizializza oggetto AnagraficaConti"]
    act2["Crea nuovo conto"]
    act3["Restituisci SUCCESS e dettagli conto"]

    err1["Restituisce PARAMETRI_MANCANTI"]
    err2["Restituisci ERRORE_GENERICO"]
    err3["Restituisce ID_ESISTENTE"]

    dec1 -- Si --> act1
    dec1 -- No --> err1
    act1 --> dec2
    dec2 -- Si --> dec3
    dec2 -- No --> err2
    dec3 -- Si --> err3
    dec3 -- No --> act2
    act2 --> dec4
    dec4 -- No --> err2
    dec4 -- Si --> act3

    style err1 stroke:#D50000
    style err2 stroke:#D50000
    style err3 stroke:#D50000
    style act3 stroke:#00C853
```

### Azione: UPD
L’azione UPD è molto simile alla precedente ma è necessario che il front end fornisca anche l’ID del conto che vuole modificare.
In caso i parametri siano completi e l’ID risulta effettivamente presente in anagrafica, lo script va ad aggiornare Intestatario e Conto in base a quanto fornito dal front end. Avviene contestualmente anche l’aggiornamento del TmUpdate.
Lo script restituisce un dato simile all’azione INS.

**Parametri Necessari:**
* ID
* Conto
* Intestatario

#### FlowChart UPD

```mermaid
flowchart TB
    dec1{"Parametri necessari presenti e valorizzat?"}
    dec2{"AnagraficaConti funzionante?"}
    dec3{"Conto già Esistente?"}
    dec4{"ID presente in anagrafica?"}
    dec5{"Conto aggiornato?"}

    act1["Inizializza oggetto AnagraficaConti"]
    act2["Aggiorna info conto"]
    act3["Restituisci SUCCESS e dettagli conto"]

    err1["Restituisce PARAMETRI_MANCANTI"]
    err2["Restituisci ERRORE_GENERICO"]
    err3["Restituisce ID_ESISTENTE"]
    err4["Restituisci ID non presente"]

    dec1 -- Si --> act1
    dec1 -- No --> err1
    
    act1 --> dec2

    dec2 --Si --> dec3
    dec2 --No --> err2
    
    dec3 -- Si --> err3
    dec3 -- No --> dec4

    dec4 -- No --> err4
    dec4 -- Si --> act2

    act2 --> dec5

    dec5 -- No --> err2
    dec5 -- Si --> act3

    style err1 stroke:#D50000
    style err2 stroke:#D50000
    style err3 stroke:#D50000
    style err4 stroke:#D50000
    style act3 stroke:#00C853
```

### Azione: DEL
Per compiere l’azione DEL è sufficiente che il front end fornisca l’ID da eliminare. In caso l’ID sia effettivamente presente in anagrafica, ne viene effettuata la cancellazione.
In questo caso lo script restituisce in output esclusivamente il return code e relativa descrizione.

**Parametri Necessari:**
* ID
  
#### FlowChart DEL
```mermaid
flowchart TB
    dec1{"Parametri necessari presenti e valorizzat?"}
    dec2{"AnagraficaConti funzionante?"}
    dec4{"ID presente in anagrafica?"}
    dec5{"Conto eliminato?"}

    act1["Inizializza oggetto AnagraficaConti"]
    act2["Elimina Conto"]
    act3["Restituisci SUCCESS"]

    err1["Restituisce PARAMETRI_MANCANTI"]
    err2["Restituisci ERRORE_GENERICO"]
    err4["Restituisci ID non presente"]

    dec1 -- Si --> act1
    dec1 -- No --> err1
    
    act1 --> dec2


    dec2 --No --> err2
    dec2 -- Si --> dec4
    

    dec4 -- No --> err4
    dec4 -- Si --> act2

    act2 --> dec5

    dec5 -- No --> err2
    dec5 -- Si --> act3

    style err1 stroke:#D50000
    style err2 stroke:#D50000
    style err4 stroke:#D50000
    style act3 stroke:#00C853
```

### Azione: SEL
Per compiere l’azione SEL non è necessario alcun parametro aggiuntivo.
Lo script estrarrà il contenuto completo dell’anagrafica e lo restituirà nel JSON di output.

**Parametri Necessari:**
Nessun parametro aggiuntivo necessario

#### FlowChart SEL
```mermaid
flowchart TB

    dec1{"AnagraficaConti funzionante?"}
    dec2{"Conti estratti?"}

    act1["Inizializza oggetto AnagraficaConti"]
    act2["Estrai Conti"]
    act3["Restituisci SUCCESS e dettagli conti"]


    err1["Restituisci ERRORE_GENERICO"]

    act1 --> dec1

    dec1 --Si --> act2
    dec1 --No --> err1

    act2 --> dec2

    dec2 --Si --> act3
    dec2 --No --> err1

    style err1 stroke:#D50000
    style act3 stroke:#00C853
```


### Azione: SELID
Come per l’azione SEL ma è necessario avere in input anche l’ID del conto da estrarre.

**Parametri Necessari:**
* ID
  
#### FlowChart SELID
```mermaid
flowchart TB
    dec1{"Parametri necessari presenti e valorizzat?"}
    dec2{"AnagraficaConti funzionante?"}
    dec4{"ID presente in anagrafica?"}
    dec5{"Conto estratto?"}

    act1["Inizializza oggetto AnagraficaConti"]
    act2["Estrai Conto"]
    act3["Restituisci SUCCESS e dettagli conto"]

    err1["Restituisce PARAMETRI_MANCANTI"]
    err2["Restituisci ERRORE_GENERICO"]
    err4["Restituisci ID non presente"]

    dec1 -- Si --> act1
    dec1 -- No --> err1
    
    act1 --> dec2


    dec2 --No --> err2
    dec2 -- Si --> dec4
    

    dec4 -- No --> err4
    dec4 -- Si --> act2

    act2 --> dec5

    dec5 -- No --> err2
    dec5 -- Si --> act3

    style err1 stroke:#D50000
    style err2 stroke:#D50000
    style err4 stroke:#D50000
    style act3 stroke:#00C853
```

### Test

Di seguito i test censiti su Apidog nella cartella AnagraficaConti:

* Inserimento in anagrafica con parametri mancanti
* Inserimento in anagrafica con azione errata
* Inserimento in anagrafica
* Inserimento in anagrafica conto già presente
* Update anagrafica di un ID
* Cancellazione di un ID
* Selezione singolo ID
* Selezione FULL

## Return Code
Di seguito i possibili return code che possono essere restituiti dallo script:
|ReturnCode|Script|ReturnCode_Desc|
|----------|------|---------------|
|ac0000|conti.php|Azione portata a termine
|ac0001|conti.php|Azione sconosciuta
|ac0002|conti.php|Parametri non completi
|ac0003|conti.php|Token non valido
|ac0004|conti.php|Conto precedentemente inserito in anagrafica
|ac0005|conti.php|ID non presente in anagrafica
|ac9999|conti.php|Errore generico

