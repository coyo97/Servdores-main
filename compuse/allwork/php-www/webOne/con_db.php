<?php
echo getenv('BASE_IP');
$databaseHost=getenv('BASE_IP');//'172.19.0.2:3306';
$databaseUsername='root';
$databasePassword='root';
$databaseName='Register';
$conex =mysqli_connect($databaseHost,$databaseUsername,$databasePassword,$databaseName);
if($conex->connect_error){
        die("Conexion fallida" . $conex->connect_error);
}
echo "conexion hecha";
?>
