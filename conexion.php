<?php

    function conexion(){

    $host = "host=dpg-d723d4v5gffc73e9sfa0-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_vtm4";
    $user = "user=test_vtm4_user";
    $password = "password=EL0VFYqoVD7JObNaIqAeNnINGZyZXlfn";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}
?>
