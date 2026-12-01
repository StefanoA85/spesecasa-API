# spesecasa-API

API REST di backend sviluppate in **PHP (`8.3`)** su **Apache** per il progetto **SpeseCasa**, collegate al database MariaDB (`spesecasa`).

* **Collezione e test endpoint:** [ApiDog — SpeseCasa](https://app.apidog.com/project/516189)

---

## Struttura del Repository

| File / Cartella | Descrizione |
| :--- | :--- |
| [API/](./API/) | Endpoint pubblici REST (`Allow from all` via `.htaccess`) |
| [API/Config/](./API/Config/) | Configurazione applicativa da `.env` ([API_Config_obj.php](./API/Config/API_Config_obj.php)) — protetta (`Deny from all`) |
| [API/Model/](./API/Model/) | Modelli dati, accesso MariaDB (`mysqli`), autenticazione OAuth/Token e serializzazione risposte — protetta (`Deny from all`) |
| [API/Utility/](./API/Utility/) | Funzioni di utilità condivise ([utility.php](./API/Utility/utility.php)) — protetta (`Deny from all`) |
| [API/Uploads/](./API/Uploads/) | Directory di destinazione per i file caricati tramite `uploadFile.php` |
| [docs/](./docs/) | Documentazione **As-Is** (Architettura, Contratti endpoint, Return Codes) |
| [composer.json](./composer.json) | Dipendenze PHP (`google/apiclient`, `phpoffice/phpspreadsheet`, `vlucas/phpdotenv`) |

---

## Documentazione (`docs/`)

### Architettura e Trasversali
* [01 - Mappa dell'Architettura d'Insieme](./docs/01-architettura-api.md) — Flusso end-to-end, routing Apache, autenticazione, modelli, accesso DB e pattern di risposta (**As-Is**).
* `02 - Endpoint: carte.php` — *(in programma)*
* `03 - Endpoint: conti.php` — *(in programma)*
* `04 - Endpoint: frequenze.php` — *(in programma)*
* `05 - Endpoint: spese.php` — *(in programma)*
* `06 - Endpoint: movimentiConti.php` — *(in programma)*
* `07 - Endpoint: uploadFile.php` — *(in programma)*
* `08 - Endpoint: landingGoogle.php` — *(in programma)*
* `09 - Endpoint: retrieveUserInfo.php` — *(in programma)*
* `10 - Endpoint: index.php` — *(in programma)*
* `11 - Censimento e Standardizzazione Return Codes (RC)` — *(in programma)*

---

## Panoramica Endpoint Esistenti

| Script | Metodo | Scopo |
| :--- | :---: | :--- |
| [API/carte.php](./API/carte.php) | `POST` | Gestione anagrafica carte (`INS`, `UPD`, `DEL`, `SEL`, `SELID`) |
| [API/conti.php](./API/conti.php) | `POST` | Gestione anagrafica conti (`INS`, `UPD`, `DEL`, `SEL`, `SELID`) |
| [API/frequenze.php](./API/frequenze.php) | `POST` | Lettura tabella di decodifica frequenze (`SEL`, `SELID`) |
| [API/spese.php](./API/spese.php) | `POST` | Gestione anagrafica spese (`INS`, `UPD`, `DEL`, `SEL`, `SELID`) |
| [API/movimentiConti.php](./API/movimentiConti.php) | `POST` | Gestione movimenti conto, import CSV e associazione spese (`IMP`, `ASS`, `SELASS`, `DEL`, `SEL`, `SELID`) |
| [API/uploadFile.php](./API/uploadFile.php) | `POST` | Caricamento file (`multipart/form-data`) in `API/Uploads/` |
| [API/landingGoogle.php](./API/landingGoogle.php) | `GET` | Callback OAuth2 Google, verifica autorizzazione e redirect al frontend |
| [API/retrieveUserInfo.php](./API/retrieveUserInfo.php) | `POST` | Estrazione dati utente dalla sessione attiva tramite `Token` |
| [API/index.php](./API/index.php) | `GET` | Script di servizio diagnostico (`phpinfo()`) |

---

## Configurazione Ambiente

Le variabili di configurazione sono caricate da `.env` nella root tramite [API_Config_obj.php](./API/Config/API_Config_obj.php) (`vlucas/phpdotenv`):

* **Ambiente e Auth:** `TEST_ENVIRONMENT`, `LOGON_TIMEOUT`, `BYPASS_TOKEN`
* **Database MariaDB:** `SQL_SERVERNAME`, `SQL_USERNAME`, `SQL_PASSWORD`, `SQL_DBNAME`
* **OAuth2 Google:** `GOOGLE_CLIENTID`, `GOOGLE_CLIENTSECRET`, `GOOGLE_REDIRECTURI`, `GOOGLE_TARGETURL`

> **Nota ambiente di sviluppo:** Nel repository `spesecasa-devEnv`, il container `spesecasa-API` monta la root del repository su `/var/www/html` ed espone il servizio su `http://localhost:8080` (redirect a HTTPS) e `https://localhost:8443`, montando `.env_api` come `/var/www/html/.env`.
