<html>
<?php
$server=getenv("DB_HOST");
$username="root";
$password=getenv("DB_ROOT_PASSWORD");

$conn=new mysqli($server,$username,$password);
if($conn->connect_error){
    echo ":´(";
}
else{
    echo "YEAH!";
}
?>
</html>
