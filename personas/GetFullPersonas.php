<?php

function GetFullPersonas(){

    $sql = "SELECT * FROM persona INNER JOIN tipo_persona ON tipo_persona.id_tipo_persona = persona.id_tipo_persona";
}
