<?php
$databaseHost='172.17.0.2:3306';
$databaseUsername='root';
$databasePassword='secret';
$databaseName='Register';
$conex =mysqli_connect($databaseHost,$databaseUsername,$databasePassword,$databaseName);
if($conex->connect_error){
        die("Conexion fallida" . $conex->connect_error);
}
echo "conexion hecha";
?>
