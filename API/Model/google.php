<?php

include_once ("./Config/API_Config_obj.php");

//include delle librerie composer
require_once '../vendor/autoload.php';

class Google
{

    private $ConfigObj = null;

    public function __construct()
    {
        $this->ConfigObj = new API_Config();
    }

    public function estraiInfoUtente(string $code)
    {
        //creazione nuovo client google
        $google_client = new Google_Client();

        //Set parametri per client google
        $google_client->setClientId($this->ConfigObj->ClientId);
        $google_client->setClientSecret($this->ConfigObj->ClientSecret);
        $google_client->setRedirectUri($this->ConfigObj->RedirectUri);

        //preparo struttura di ritorno
        $infoUtente = [
            'Token' => '',
            'Nome' => '',
            'Cognome' => '',
            'Email' => '',
        ];

        $Token = $google_client->fetchAccessTokenWithAuthCode($code);
        //se la decodifica del token non restituisce errore
        if (!isset($Token['error'])) {
            //estraggo il token d'accesso
            $AccessToken = $Token['access_token'];
            //lo imposto nel client google
            $google_client->setAccessToken($AccessToken);
            $google_service = new Google_Service_Oauth2($google_client);
            //estraggo i dati utente
            $data = $google_service->userinfo->get();
            $Nome = $data['given_name'];
            $Cognome = $data['family_name'];
            $Email = $data['email'];

            $infoUtente['Token'] = $AccessToken;
            $infoUtente['Nome'] = $Nome;
            $infoUtente['Cognome'] = $Cognome;
            $infoUtente['Email'] = $Email;

            return $infoUtente;
        } else {
            return null;
        }


    }


}


