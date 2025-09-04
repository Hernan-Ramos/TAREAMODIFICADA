<?php
$bd = mysqli_connect('localhost', 'root', '', 'sitio');
$resultado = mysqli_query($bd, 'SELECT * FROM persona');
while($fila=mysqli_fetch_array($resultado)){
  print_r($fila);
  echo"<br>";
}
?>
