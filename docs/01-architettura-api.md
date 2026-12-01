# Mappa dell'Architettura d'Insieme — `spesecasa-API`

Questo documento descrive l'architettura **As-Is** del backend REST **SpeseCasa** (`PHP 8.3` su **Apache** con **MariaDB**), ricavata direttamente dall'analisi del codice in `spesecasa-API` e della configurazione infrastrutturale in `spesecasa-devEnv`.

---

## 1. Vista Architetturale d'Insieme

L'applicazione segue una separazione procedurale/a oggetti su quattro livelli principali, senza framework di routing né front controller centralizzato: ogni endpoint corrisponde direttamente a uno script PHP esposto sotto `/API/`.

```mermaid
flowchart TD
    Client["Client HTTP / Frontend Angular / ApiDog"] -->|"HTTP :8080 (redirect 301) / HTTPS :8443"| Apache["Apache 2 + mod_ssl + mod_rewrite"]

    subgraph WebLayer["Livello Esposizione e Sicurezza (.htaccess)"]
        Apache --> RootHTA["Root .htaccess (Deny from all)"]
        Apache --> ApiHTA["API/.htaccess (Allow from all)"]
        ApiHTA --> SubHTA["Config/ Model/ Utility/ (.htaccess: Deny from all)"]
    end

    subgraph Controllers["Livello Controller (API/*.php)"]
        CRUD["Endpoint CRUD JSON (carte, conti, frequenze, spese, movimentiConti)"]
        AuthCtrl["Endpoint Auth (landingGoogle, retrieveUserInfo)"]
        UtilCtrl["Endpoint Servizio (uploadFile, index)"]
    end

    ApiHTA --> CRUD
    ApiHTA --> AuthCtrl
    ApiHTA --> UtilCtrl

    subgraph CrossCutting["Configurazione e Sessione"]
        Config["API_Config_obj.php (.env via phpdotenv)"]
        Utente["utente.php (validazione Token / TB_Login / TB_Users)"]
        GoogleModel["google.php (OAuth2 via google/apiclient)"]
    end

    CRUD -->|"Se Debug != 1"| Utente
    CRUD --> Config
    AuthCtrl --> GoogleModel
    AuthCtrl --> Utente
    AuthCtrl --> Config

    subgraph Models["Livello Model & DTO (API/Model/*.php)"]
        AnagModels["AnagraficaCarte / Conti / Frequenze / Spese / GestioneMovimentiConti"]
        DTO["modello.php (Conto, Carta, Frequenza, Spesa, MovimentoConto, SpesaAssociata)"]
        Resp["Response.php (RC, ResponseRC, *Response)"]
    end

    CRUD --> AnagModels
    AnagModels --> DTO
    CRUD -->|"carte, conti, frequenze, spese"| Resp
    CRUD -->|"movimentiConti (inline JSON)"| Client
    Resp -->|"JSON dati"| Client

    subgraph DB["MariaDB 10.6.23 (schema spesecasa)"]
        Views["Viste SQL (V_Carte, V_Conti, V_Spese, V_MovimentiConti, V_AssMovimentiSpese)"]
        Tables["Tabelle (TB_Conti, TB_Carte, TB_Spese, TB_Frequenze, TB_MovimentiConti, TB_AssMovimentiSpese, TB_Users, TB_Login)"]
    end

    AnagModels -->|"SELECT (letture)"| Views
    AnagModels -->|"SELECT TB_Frequenze / check ID"| Tables
    AnagModels -->|"INSERT / UPDATE / DELETE (transazioni)"| Tables
    Utente -->|"SELECT / INSERT"| Tables

    UtilCtrl -->|"uploadFile.php (salvataggio locale)"| Uploads["API/Uploads/"]
```

---

## 2. Flusso di Esecuzione delle Richieste

### 2.1 Flusso Standard Endpoint CRUD (`POST` JSON)

Gli endpoint `carte.php`, `conti.php`, `frequenze.php`, `spese.php` e `movimentiConti.php` adottano una sequenza uniforme di esecuzione:

```mermaid
sequenceDiagram
    autonumber
    participant C as Client
    participant E as Controller (API/*.php)
    participant U as utente (Model/utente.php)
    participant CFG as API_Config (Config/API_Config_obj.php)
    participant M as Model di Dominio (API/Model/*.php)
    participant DB as MariaDB (spesecasa)

    C->>E: POST /API/<risorsa>.php (JSON body)
    E->>E: Decode JSON & check presenza di tutte le chiavi attese
    alt Chiavi mancanti
        E-->>C: JSON errore (sc0002 / ac0002)
    end
    E->>U: new utente() -> apre connessione mysqli #1
    U->>CFG: carica .env
    alt Debug == 0 (TEST_ENVIRONMENT=0)
        E->>U: tokenValido(Token)
        U->>DB: SELECT su TB_Login (entro LOGON_TIMEOUT min)
        alt Token non valido / scaduto
            E-->>C: JSON errore (sc0003 / ac0003)
        end
    end
    E->>E: Verifica Azione ammessa (INS, UPD, DEL, SEL, SELID, IMP, ASS, SELASS)
    E->>M: new ModelDominio() -> apre connessione mysqli #2
    E->>M: Esecuzione metodo di lettura/scrittura
    M->>DB: Query su V_* (lettura) o transazione su TB_* (scrittura)
    DB-->>M: Resultset / esito transazione
    M-->>E: Oggetti DTO (modello.php) o bool
    E-->>C: JSON {"dati": [{"RC": "...", "DesRC": "...", "<Entita>": [...]}]}
```

### 2.2 Flussi Speciali (OAuth2 Google e Upload File)

* **Login Google ([landingGoogle.php](../API/landingGoogle.php)):** riceve una `GET` con `code` e `state` da Google OAuth2, scambia il `code` per i dati utente tramite `Google::estraiInfoUtente()`, verifica autorizzazione su `TB_Users` (`utenteAutorizzato()`), registra il token in `TB_Login` (`registraAccesso()`) e reindirizza il browser verso `GOOGLE_TARGETURL` passando `Rc`, `RcDes` e `Token` in query string.
* **Info Utente ([retrieveUserInfo.php](../API/retrieveUserInfo.php)):** riceve `POST` JSON con `Token`, verifica validità su `TB_Login` (indipendentemente da `Debug`) e restituisce `{"dati": [{"Tkn", "Nome", "Cognome", "Email"}]}`.
* **Caricamento File ([uploadFile.php](../API/uploadFile.php)):** riceve `POST` `multipart/form-data` con campo `file` e salva il file in `API/Uploads/` restituendo il path relativo in `NomeFile`, propedeutico all'azione `IMP` di `movimentiConti.php`.

---

## 3. Dettaglio dei Livelli Architetturali

### 3.1 Livello Web, Apache e Controllo Accessi

Nel setup Docker (`spesecasa-devEnv`):
* Il VirtualHost HTTP (`*:80`, esposto su `:8080`) forza il redirect `301` verso HTTPS (`*:443`, esposto su `:8443`).
* La `DocumentRoot` è `/var/www/html`, montata sulla root di `spesecasa-API`, con `AllowOverride All`.
* Non esistono regole di URL rewriting applicative per gli endpoint: ogni risorsa è invocata tramite il nome fisico dello script (`/API/<nome>.php`).
* La visibilità HTTP è controllata tramite file `.htaccess`:
  * [/.htaccess](../.htaccess): `Deny from all` (blocca l'accesso diretto a root, `.env`, `composer.*`, `vendor/`).
  * [API/.htaccess](../API/.htaccess): `Allow from all` (espone gli script PHP di endpoint).
  * `API/Config/.htaccess`, `API/Model/.htaccess`, `API/Utility/.htaccess`: `Deny from all` (impediscono l'accesso HTTP diretto ai file interni).

### 3.2 Configurazione e Dipendenze (`API/Config/` e `composer.json`)

* **Configurazione attiva ([API_Config_obj.php](../API/Config/API_Config_obj.php)):** legge le variabili da `.env` tramite `vlucas/phpdotenv`, imposta il fuso orario `Europe/Rome` e attiva `display_errors` / `E_ALL` quando `TEST_ENVIRONMENT == 1`.
* **Dipendenze Composer ([composer.json](../composer.json)):**
  * `vlucas/phpdotenv` (`^5.6`) — caricamento `.env` in `API_Config`.
  * `google/apiclient` (`^2.0`) — scambio auth code e lettura profilo OAuth2 in [google.php](../API/Model/google.php).
  * `phpoffice/phpspreadsheet` (`^1.29`) — presente nelle dipendenze, attualmente non ancora utilizzata in `GestioneMovimentiConti::importaMovimenti()` (che legge CSV con `fgetcsv`).
* **File legacy presenti ma inutilizzati:** [API_Config.php](../API/Config/API_Config.php) (parametri procedurali hardcoded) e [database.php](../API/Model/database.php) (classe `Database` non referenziata dai controller attivi).

### 3.3 Censimento Endpoint (`API/*.php`)

| Endpoint | Metodo | Input | Controllo Token | Model Utilizzato | Formato Risposta |
| :--- | :---: | :--- | :--- | :--- | :--- |
| [carte.php](../API/carte.php) | `POST` | JSON (`5` chiavi) | `utente->tokenValido()` se `Debug == 0` | `AnagraficaCarte` | `CarteResponse` (`sc*`) |
| [conti.php](../API/conti.php) | `POST` | JSON (`5` chiavi) | `utente->tokenValido()` se `Debug == 0` | `AnagraficaConti` | `ContiResponse` (`sc*`) |
| [frequenze.php](../API/frequenze.php) | `POST` | JSON (`3` chiavi) | `utente->tokenValido()` se `Debug == 0` | `AnagraficaFrequenze` | `FrequenzeResponse` (`sc*`) |
| [spese.php](../API/spese.php) | `POST` | JSON (`8` chiavi) | `utente->tokenValido()` se `Debug == 0` | `AnagraficaSpese` | `SpeseResponse` (`sc*`) |
| [movimentiConti.php](../API/movimentiConti.php) | `POST` | JSON (`6` chiavi) | `utente->tokenValido()` se `Debug == 0` | `GestioneMovimentiConti` | Array inline (`ac*`) |
| [uploadFile.php](../API/uploadFile.php) | `POST` | `multipart/form-data` (`file`) | Nessuno | Nessuno (filesystem `API/Uploads/`) | Array inline (`000*`) |
| [landingGoogle.php](../API/landingGoogle.php) | `GET` | Query (`state`, `code`) | OAuth2 Google + `TB_Users` | `Google`, `utente` | HTTP `Location` redirect (`lg*`) |
| [retrieveUserInfo.php](../API/retrieveUserInfo.php) | `POST` | JSON (`Token`) | Sempre attivo (`utente->tokenValido()`) | `utente` | Array inline (senza `RC`) |
| [index.php](../API/index.php) | `GET` | Nessuno | Nessuno | Nessuno (`API_Config`) | HTML `phpinfo()` |

### 3.4 Autenticazione e Gestione Sessione (`utente.php` e `google.php`)

1. Il login avviene tramite callback Google su `landingGoogle.php`.
2. `utente::utenteAutorizzato()` verifica che l'email esista in `TB_Users` con `Login = 1`.
3. `utente::registraAccesso()` salva `AccessToken`, `User`, `Nome`, `Cognome`, `TmLogin` e `TmUltimaOperazione` in `TB_Login`.
4. Nei controller CRUD (quando `TEST_ENVIRONMENT` è `0`) e in `retrieveUserInfo.php`, `utente::tokenValido()` controlla che `AccessToken` esista in `TB_Login` e che `TIMESTAMPDIFF(MINUTE, TmUltimaOperazione, CURRENT_TIMESTAMP) <= LogonTimeout` (`5` minuti in configurazione standard).

> **Nota As-Is:** [utility.php](../API/Utility/utility.php) definisce `verificaToken($Token)` basata su `BYPASS_TOKEN`, ma risulta inclusa nei controller CRUD senza essere invocata; il bypass effettivo dipende da `TEST_ENVIRONMENT` (`$ApiConfig->Debug`).

### 3.5 Livello Model, Connessioni DB e DTO (`API/Model/`)

* **Connessioni:** ogni classe Model (`utente`, `AnagraficaCarte`, `AnagraficaConti`, `AnagraficaFrequenze`, `AnagraficaSpese`, `GestioneMovimentiConti`) istanzia `new API_Config()` e apre una propria connessione `new mysqli(...)` nel costruttore, chiudendola nel distruttore. Una tipica chiamata CRUD apre quindi **2 connessioni** distinte al database.
* **Pattern di accesso dati:**
  * Le **letture** (`SEL`, `SELID`, `SELASS`) interrogano le viste `V_Carte`, `V_Conti`, `V_Spese`, `V_MovimentiConti`, `V_AssMovimentiSpese` (e la tabella `TB_Frequenze` per le frequenze).
  * Le **scritture** (`INS`, `UPD`, `DEL`, `IMP`, `ASS`) operano sulle tabelle `TB_*` sotto transazione `mysqli` (`begin_transaction()` / `commit()` / `rollback()`).
  * Le classi di dominio in [modello.php](../API/Model/modello.php) (`Conto`, `Carta`, `Frequenza`, `Spesa`, `MovimentoConto`, `SpesaAssociata`) fungono da DTO serializzati direttamente da `json_encode()`.

### 3.6 Livello Response (`API/Model/Response.php` vs Inline)

Tutti gli endpoint JSON adottano il wrapper radice `{"dati": [ ... ]}`, ma con due implementazioni distinte:
1. **Classi tipizzate ([Response.php](../API/Model/Response.php)):** usate da `carte.php`, `conti.php`, `frequenze.php`, `spese.php`. Combinano un oggetto `RC` (fornito dai metodi statici di `ResponseRC`, prefisso `sc*`) con un array tipizzato di DTO (`Carte`, `Conti`, `Frequenze`, `Spese`).
2. **Array associativi inline:** usati da `movimentiConti.php` (prefisso `ac*`, chiavi `Movimenti` / `SpeseAssociate`), `uploadFile.php` (codici `0000`–`0002`, chiave `NomeFile`) e `retrieveUserInfo.php` (solo campi utente senza `RC`/`DesRC`).

---

## 4. Note su Criticità e Ambiguità Rilevate

Durante la mappatura **As-Is** del codice sono emerse diverse ambiguità, asimmetrie tra endpoint e bug latenti (es. gestione token, validazione parametri, inversione parametri in `AnagraficaConti`, difformità nei formati di errore). Tali punti sono raccolti e tracciati separatamente nel documento di lavoro condiviso in `GeminiWorkspace` per essere risolti prima della **Fase 2** (Consolidamento e Debito Tecnico).
