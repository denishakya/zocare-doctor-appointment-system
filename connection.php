<?php

    $database= new mysqli("localhost","root","","zocare");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>