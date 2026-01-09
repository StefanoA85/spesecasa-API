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
    public static function SUCCESS(): RC
    {
        return new RC("sc0000", "Azione portata a termine");
    }

    public static function AZIONE_SCONOSCIUTA(): RC
    {
        return new RC("sc0001", "Azione sconosciuta");
    }

    public static function PARAMETRI_MANCANTI(): RC
    {
        return new RC("sc0002", "Parametri non completi");
    }

    public static function TOKEN_NON_VALIDO(): RC
    {
        return new RC("sc0003", "Token non valido");
    }

    public static function ID_ESISTENTE(): RC
    {
        return new RC("sc0004", "Elemento precedentemente inserito nella base dati");
    }

    public static function ID_NON_PRESENTE(): RC
    {
        return new RC("sc0005", "ID non presente in base dati");
    }

    public static function SPESA_CC_ESISTENTE(): RC
    {
        return new RC("sc0006", "ID non presente in base dati");
    }
    public static function SALDO_SPESA_NON_ZERO(): RC
    {
        return new RC("sc0007", "Saldo spesa non zero");
    }

    public static function ERRORE_GENERICO(): RC
    {
        return new RC("sc9999", "Errore Generico");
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

        if ($exit) {
            exit;
        }
    }
}

class CarteResponse
{
    public string $RC;
    public string $DesRC;

    /** @var Carta[] */
    public array $Carte;

    public function __construct(RC $event, array $Carte = [])
    {
        foreach ($Carte as $c) {
            if (!$c instanceof Carta) {
                throw new InvalidArgumentException("Carte deve contenere solo oggetti Carta");
            }
        }

        $this->RC = $event->RC;
        $this->DesRC = $event->DesRC;
        $this->Carte = $Carte;
    }

    public function send(bool $exit = false): void
    {
        $response = ["RC" => $this->RC, "DesRC" => $this->DesRC, "Conti" => $this->Carte];

        $output = [
            "dati" => [$response]
        ];

        //invio JSON nella response
        echo json_encode($output);

        if ($exit) {
            exit;
        }
    }
}

class FrequenzeResponse
{
    public string $RC;
    public string $DesRC;

    /** @var Frequenza[] */
    public array $Frequenze;

    public function __construct(RC $event, array $Frequenze = [])
    {
        foreach ($Frequenze as $c) {
            if (!$c instanceof Frequenza) {
                throw new InvalidArgumentException("Frequenze deve contenere solo oggetti Frequenza");
            }
        }

        $this->RC = $event->RC;
        $this->DesRC = $event->DesRC;
        $this->Frequenze = $Frequenze;
    }

    public function send(bool $exit = false): void
    {
        $response = ["RC" => $this->RC, "DesRC" => $this->DesRC, "Conti" => $this->Frequenze];

        $output = [
            "dati" => [$response]
        ];

        //invio JSON nella response
        echo json_encode($output);

        if ($exit) {
            exit;
        }
    }
}

class SpeseResponse
{
    public string $RC;
    public string $DesRC;

    /** @var Spesa[] */
    public array $Spese;

    public function __construct(RC $event, array $Spese = [])
    {
        foreach ($Spese as $c) {
            if (!$c instanceof Spesa) {
                throw new InvalidArgumentException("Spese deve contenere solo oggetti Spesa");
            }
        }

        $this->RC = $event->RC;
        $this->DesRC = $event->DesRC;
        $this->Spese = $Spese;
    }

    public function send(bool $exit = false): void
    {
        $response = ["RC" => $this->RC, "DesRC" => $this->DesRC, "Conti" => $this->Spese];

        $output = [
            "dati" => [$response]
        ];

        //invio JSON nella response
        echo json_encode($output);

        if ($exit) {
            exit;
        }
    }
}