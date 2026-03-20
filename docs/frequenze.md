# Retrieve Frequenza

## Script:

```bash
/API/frequenze.php
```

## Parametri Input:

L’API si aspetta un JSON trasmesso con metodo POST:

```json
{
    "Token": "XXXXX",
    "Azione": "XXXXX",
    "ID": "NN"
}
```

## JSON Restituito:

```json
{
    "dati": [
        {
            "RC": "XXXXX",
            "DesRC": "XXXXX",
            "Frequenze": [
                {
                    "ID": NN,
                    "Frequenza": "XXXXX",
                    "PagamentiAnnui": NN,
                    "TmInsert": "YYYY-MM-DD HH:MM:SS",
                    "TmUpdate": "YYYY-MM-DD HH:MM:SS"
                },
                .....
            ]
        }
    ]
}
```