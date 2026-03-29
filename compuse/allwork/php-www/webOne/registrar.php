<?php
include("con_db.php");

if(isset($_POST['name']) && isset($_POST['apellido'])){
        $nombre = $_POST['name'];
        $apellido = $_POST['apellido'];

        $queryInsert = "INSERT INTO dato VALUES('$nombre','$apellido')";
        if($conex->query($queryInsert) === TRUE){
                echo "Insertado";
        }else{
                echo "Error " . $queryInsert . "<br>" . $conex->error;
        }

        $querySelect = "SELECT nombre, apellido FROM dato";
        $result = $conex->query($querySelect);

        if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                        echo  $row["nombre"] . " " . $row["apellido"] . "<br>";
                }
        }else{
                echo "NO EXITEN DATOS";
        }

        $conex->close();
}
?>