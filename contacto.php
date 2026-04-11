<?php 
   require_once "config.php";

   if ($_SERVER["REQUEST_METHOD"]== "POST"){
      $nombre = htmlspecialchars($_POST['nombre']);
      $correo = htmlspecialchars($_POST['correo']);
      $mensaje = htmlspecialchars($_POST['mensaje']);

      mysqli_query($mysqli, "INSERT INTO mensajes (nombre, correo, mensaje) VALUES ('$nombre','$correo','$mensaje')");

      echo "<h1> Hola, ". ($nombre) . "</h1>";
      echo "<h1> Hola, ". ($correo) . "</h1>";
      echo "<h1> Hola, ". ($mensaje) . "</h1>";
   }


     
$resultado = mysqli_query($mysqli ,"SELECT * FROM mensajes "); 
    while($fila = mysqli_fetch_assoc($resultado)){
    // aquí cada $fila tiene ['nombre'], ['correo'], ['mensaje']

    echo ($fila[ 'nombre']."<br>" . $fila[ 'correo'] . "<br>" . $fila[ 'mensaje']."<hr>");
    }
 
 ?>