# Gestione Anagrafica Spese

## Script:

```bash
/API/spese.php
```

## Parametri Input:

L’API si aspetta un JSON trasmesso con metodo POST:

```json
{
    "Token": "XXXXX",
    "Azione": "XXXXX",
    "ID": NN,
    "DescSpesa": "XXXXX",
    "Attivo": NN,
    "Frequenza": NN,
    "ImportoPagamento": NN,
    "SpesaCartaCredito": NN
}
```

## JSON Restituito:

```json
{
    "dati": [
        {
            "RC": "XXXXX",
            "DesRC": "XXXXX",
            "Carte": [
                {
                    "ID": NN,
                    "Carta": "XXXXX",
                    "IdConto": NN,
                    "Conto": "XXXXX",
                    "TmInsert": "YYYY-MM-DD HH:MM:SS",
                    "TmUpdate": "YYYY-MM-DD HH:MM:SS"
                },
                ...
            ]
        }
    ]
}
```