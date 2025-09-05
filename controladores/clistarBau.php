<?php
  include_once 'mclase.php';
  $datos = new Conexion();
  $datos->Conectar();
  echo "BAUTISMO";

  echo("<table class='result-table'>");

  echo("<thead>");
  echo("<tr class='filaFija'>");
  
  echo("<th scope='col'>Clave</th>");
  echo("<th scope='col'>Nombre</th>");
  echo("<th scope='col'>Apellido pa</th>");
  echo("<th scope='col'>apellido ma</th>");
  echo("<th scope='col'>opcion </th>");

  echo(" </tr>");
  echo(" </thead>");
  echo(" <tbody>");

  if (isset($_GET['buscar'])) {
    $xaño1 = $_GET['año1'];
    $xaño2 = $_GET['año2'];
    
    $apellidos = $_GET['buscar'];
    $apellidos_partes = explode(" ", $apellidos);
    $xPadreape1 = $apellidos_partes[0];
    $xMadreape1 = count($apellidos_partes) > 1 ? $apellidos_partes[1] : "";

    if (empty($apellidos_partes)) {
      echo "escriba un valor";
    } elseif (empty($xMadreape1)) {
      $maximoElementos = $datos->Buscarmax("SELECT count(clave) FROM Bautismos WHERE (`Padreape1` LIKE '".$xPadreape1."%') AND YEAR(fechabau) BETWEEN '".$xaño1."' AND '".$xaño2."'");

      echo " ",  $maximoElementos;
      $datos->Listarb("SELECT clave, Nombre, Padreape1, Madreape1 FROM Bautismos WHERE (`Padreape1` LIKE '".$xPadreape1."%') AND YEAR(fechabau) BETWEEN '".$xaño1."' AND '".$xaño2."' ORDER BY clave DESC LIMIT 200");
  
      echo("</tbody>");
      echo("</table>");
  } else {
      $maximoElementos = $datos->Buscarmax("SELECT count(clave) FROM Bautismos WHERE (`Padreape1` LIKE '".$xPadreape1."%' AND `Madreape1` LIKE '".$xMadreape1."%') AND YEAR(fechabau) BETWEEN '".$xaño1."' AND '".$xaño2."'");
  
      echo " ",  $maximoElementos;
      $datos->Listarb("SELECT clave, Nombre, Padreape1, Madreape1 FROM Bautismos WHERE (`Padreape1` LIKE '".$xPadreape1."%' AND `Madreape1` LIKE '".$xMadreape1."%') AND YEAR(fechabau) BETWEEN '".$xaño1."' AND '".$xaño2."' ORDER BY clave DESC LIMIT 200");
  
      echo("</tbody>");
      echo("</table>");
    }
  }
?>
