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