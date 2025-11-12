<?php
include_once ("./Config/API_Config_obj.php");

function verificaToken($Token)
{
    $Config_obj = new API_Config();

    if ($Config_obj->BypassToken == 1) {
        return true;
    } else {
        return false;
    }

}

?>