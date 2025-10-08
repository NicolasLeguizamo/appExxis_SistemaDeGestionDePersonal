<?php
$server = 'db';
$user = 'root';
$clave = 'Root*Pass123';
$db = 'ejercicioclase';

$link = new mysqli($server, $user, $clave, $db);

if ($link->connect_error) {
    echo "<h4 class='text-danger text-center'>conexión no establecida</h4>";
}




