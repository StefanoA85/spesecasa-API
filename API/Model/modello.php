<?php
class Conto
{
    public int $ID;
    public string $Conto;
    public string $Intestatario;
    public float $Saldo;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(int $ID, string $Conto, string $Intestatario, float $Saldo, string $TmInsert, string $TmUpdate)
    {
        $this->ID = $ID;
        $this->Conto = $Conto;
        $this->Intestatario = $Intestatario;
        $this->Saldo = $Saldo;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}

class Carta
{
    public int $ID;
    public string $Carta;
    public int $IdConto;
    public string $Conto;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(int $ID, string $Carta, int $IdConto, string $Conto, string $TmInsert, string $TmUpdate)
    {
        $this->ID = $ID;
        $this->Carta = $Carta;
        $this->IdConto = $IdConto;
        $this->Conto = $Conto;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}

class Frequenza
{
    public int $ID;
    public string $Frequenza;
    public int $PagamentiAnnui;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(int $ID, string $Frequenza, int $PagamentiAnnui, string $TmInsert, string $TmUpdate)
    {
        $this->ID = $ID;
        $this->Frequenza = $Frequenza;
        $this->PagamentiAnnui = $PagamentiAnnui;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}

class Spesa
{
    public int $ID;
    public string $DescSpesa;
    public int $IdFrequenza;
    public string $Frequenza;
    public int $Attivo;
    public float $ImportoPagamento;
    public float $BudgetMensile;
    public int $SpesaCartaCredito;
    public float $Saldo;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(
        int $ID,
        string $DescSpesa,
        int $IdFrequenza,
        string $Frequenza,
        int $Attivo,
        float $ImportoPagamento,
        float $BudgetMensile,
        int $SpesaCartaCredito,
        float $Saldo,
        string $TmInsert,
        string $TmUpdate
    ) {
        $this->ID = $ID;
        $this->DescSpesa = $DescSpesa;
        $this->IdFrequenza = $IdFrequenza;
        $this->Frequenza = $Frequenza;
        $this->Attivo = $Attivo;
        $this->ImportoPagamento = $ImportoPagamento;
        $this->BudgetMensile = $BudgetMensile;
        $this->SpesaCartaCredito = $SpesaCartaCredito;
        $this->Saldo = $Saldo;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}

class MovimentoConto
{
    public int $ID;
    public int $IdConto;
    public string $Conto;
    public string $DataRegistrazione;
    public string $DataValuta;
    public string $Descrizione;
    public float $Importo;
    public int $Stipendio;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(
        int $ID,
        int $IdConto,
        string $Conto,
        string $DataRegistrazione,
        string $DataValuta,
        string $Descrizione,
        float $Importo,
        int $Stipendio,
        string $TmInsert,
        string $TmUpdate
    ) {
        $this->ID = $ID;
        $this->IdConto = $IdConto;
        $this->Conto = $Conto;
        $this->DataRegistrazione = $DataRegistrazione;
        $this->DataValuta = $DataValuta;
        $this->Descrizione = $Descrizione;
        $this->Importo = $Importo;
        $this->Stipendio = $Stipendio;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}

class SpesaAssociata
{
    public int $ID;
    public int $Movimento;
    public int $Spesa;
    public float $Importo;
    public string $Nota;
    public string $TmInsert;
    public string $TmUpdate;

    public function __construct(
        int $ID,
        int $Movimento,
        int $Spesa,
        float $Importo,
        string $Nota,
        string $TmInsert,
        string $TmUpdate
    ) {
        $this->ID = $ID;
        $this->Movimento = $Movimento;
        $this->Spesa = $Spesa;
        $this->Importo = $Importo;
        $this->Nota = $Nota;
        $this->TmInsert = $TmInsert;
        $this->TmUpdate = $TmUpdate;

    }
}