<?php

class ResponseEvents {
    const SUCCESS = ["RC" => "ac0000", "DesRC" => "Azione portata a termine"];
    const ERRORE_GENERICO = ["RC" => "ac9999", "DesRC" => "Errore Generico"];
    const PARAMETRI_MANCANTI = ["RC" => "ac0002", "DesRC" => "Parametri non completi"];
    const TOKEN_NON_VALIDO = ["RC" => "ac0003", "DesRC" => "Token non valido"];
    const AZIONE_SCONOSCIUTA = ["RC" => "ac0001", "DesRC" => "Azione sconosciuta"];
    const ID_NON_PRESENTE = ["RC" => "ac0005", "DesRC" => "ID non presente in base dati"];
    const ID_ESISTENTE = ["RC" => "ac0004", "DesRC" => "Elemento precedentemente inserito nella base dati"];


    const AZIONE_NON_RICONOSCIUTA = ["RC" => "ac0002", "DesRC" => "Azione non riconosciuta"];
    const LISTA_CONTI_RECUPERATA = ["RC" => "ac1000", "DesRC" => "Lista conti recuperata"];
}

class ApiResponse
{
    public array $dati; // Contiene la risposta specifica dell'API

    public function __construct(mixed $dati)
    {
        $this->dati[] = $dati;
    }

    public function toJson(): string
    {
        return json_encode($this);
    }
}

class ContiResponse
{
    public string $RC;
    public string $DesRC;
    public array $Conti;

    public function __construct(array $event, array $Conti = [])
    {
        $this->RC = $event['RC'];
        $this->DesRC = $event['DesRC'];
        $this->Conti = $Conti;
    }
}


