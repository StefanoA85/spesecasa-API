<?php

class RC
{
    public string $RC;
    public string $DesRC;

    public function __construct(string $RC, string $DesRC)
    {
        $this->RC = $RC;
        $this->DesRC = $DesRC;
    }
}

class ResponseRC
{
    public static function SUCCESS(): RC {
        return new RC("sc0000", "Azione portata a termine");
    }

    public static function ERRORE_GENERICO(): RC {
        return new RC("sc9999", "Errore Generico");
    }

    public static function PARAMETRI_MANCANTI(): RC {
        return new RC("sc0002", "Parametri non completi");
    }

    public static function TOKEN_NON_VALIDO(): RC {
        return new RC("sc0003", "Token non valido");
    }

    public static function AZIONE_SCONOSCIUTA(): RC {
        return new RC("sc0001", "Azione sconosciuta");
    }

    public static function ID_NON_PRESENTE(): RC {
        return new RC("sc0005", "ID non presente in base dati");
    }

    public static function ID_ESISTENTE(): RC {
        return new RC("sc0004", "Elemento precedentemente inserito nella base dati");
    }

    public static function AZIONE_NON_RICONOSCIUTA(): RC {
        return new RC("sc0002", "Azione non riconosciuta");
    }

    public static function LISTA_CONTI_RECUPERATA(): RC {
        return new RC("sc1000", "Lista conti recuperata");
    }

}

class ContiResponse
{
    public string $RC;
    public string $DesRC;

    /** @var Conto[] */
    public array $Conti;

    public function __construct(RC $event, array $Conti = [])
    {
        foreach ($Conti as $c) {
            if (!$c instanceof Conto) {
                throw new InvalidArgumentException("Conti deve contenere solo oggetti Conto");
            }
        }

        $this->RC = $event->RC;
        $this->DesRC = $event->DesRC;
        $this->Conti = $Conti;
    }

    public function send(bool $exit = false): void
    {
        $response = ["RC" => $this->RC, "DesRC" => $this->DesRC, "Conti" => $this->Conti];

        $output = [
            "dati" => [$response]
        ];

        //invio JSON nella response
        echo json_encode($output);

        if($exit) {
            exit;
        }
    }
}
