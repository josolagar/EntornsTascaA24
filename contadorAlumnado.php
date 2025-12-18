<?php
date_default_timezone_set('Europe/Madrid');

$fecha=date("d/m/Y H:i:s");

if(isset($_COOKIE["visita"])){
    setcookie('visita', $_COOKIE['visita']+1, time()+365*24*60*60);
    print "<h2>Hola de nou, és la visita número: " . $_COOKIE['visita']. ".</h2>";

}else{
    print "<h2> Hola, aquesta és la primera vegada que entres en aquesta pàgina. </h2>";
    setcookie("visita", 2);
}
print "<h2> La data actual de l'última visita és: " . $fecha . ".</h2>";

?>