# Response

I response vengono construiti dinamicamente all'interno delle API.
La struttura è fissa e segue il seguente modello JSON:

```JSON
{
  "dati":[
          {
            "RC":"XXXXX",
            "DesRC":"XXXXX",
            "ZZZ": [
                ...
            ]
          }
        ]
}
```

Dove "ZZZ" è un array contenente la struttura della specifica entità del Modello.

**Entità del modello**
* Conto
* Carta
* Frequenza
* Spesa
* MovimentoConto
* UserInfo


A livello di codice la creazione della response viene gestita dalle seguenti classi:

```mermaid
classDiagram
direction TB
    class RC {
	    String RC
	    String DesRC
    }

    class ResponseRC {
	    Static XXXX() RC
    }

    class ZZZResponse {
	    String RC
        String DesRC
        Array <Entity>[]

        send([Bool exit]) void
    }

    ResponseRC <|-- RC
    ZZZResponse <|-- ResponseRC

note for RC "Struttura base dei Return Code"

note for ResponseRC "Contiene tanti metodi XXXX() quanti le tipologie di RC da restituire"

note for ZZZResponse "Esiste una classe per ogni API esistente (ZZZ da sostituire con l'API).
                      Contiene un array di oggetti di interesse dell'API."
```