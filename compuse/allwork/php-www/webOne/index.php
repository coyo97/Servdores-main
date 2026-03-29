<!DOCTYPE html>
<html>
<head>
     <title>REGISTRO</TITLE>
     <meta charset="utf-8">
     <!-- <link rel="stylesheet" type="text/css" href="estilo.css"> -->
</head>
<body>
     <form method="post">
         <h1>REGISTRATE</H1>
         <input type="txt" name="name" placeholder="Nombre">
	 <input type="txt" name="apellido" placeholder="Apellido">
         <input type="submit" name="Register">
     </form>
     <?php
      include("./registrar.php");
     ?>
</body>
</html>
