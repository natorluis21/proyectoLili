<?php
class Conexion{
    private $con;
    public function Conectar(){
         include_once 'mconfig.php';
         $this->con=mysqli_connect($s,$u,$p,$bd);
         
    }
    public function Listar($sql1){
        $r=mysqli_query($this->con,$sql1);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){           
            echo ("<tbody>");
            echo("<tr>");
            for($w=1;$w<=$ncampos;++$w){                
                echo("<td>");
                echo $re[$w-1]," ";                
            }
                
            echo("</tr>");
            echo "</tbody>";
            }           
        
    }

    public function Consultar($sql2){
        mysqli_query($this->con,$sql2);
    }
    public function usub($sql3){
        $r=mysqli_query($this->con,$sql3);
        $xnombre="";
        if ($re=mysqli_fetch_array($r)){
            $xnombre=$re[2];
        }
        return $xnombre;
    }
    public function contb($sql3){
        $r=mysqli_query($this->con,$sql3);
        $xnombre="";
        if ($re=mysqli_fetch_array($r)){
            $xnombre=$re[3];
        }
        return $xnombre;
    }
    public function Buscarmax($sql4){
        $r=mysqli_query($this->con,$sql4);
        $xmum="";
        if ($re=mysqli_fetch_array($r)){
            $xmum=$re[0];
        }
        return $xmum;
        
    }
    public function Nomb($sql5){
        $r=mysqli_query($this->con,$sql5);
        $xnombre="";
        if ($re=mysqli_fetch_array($r)){
            $xnombre=$re[1];
        }
        return $xnombre;
    }
    public function ListarE($sql6){
        $r=mysqli_query($this->con,$sql6);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){
            echo ("<tbody>");
            echo("<tr>");
            
            for($w=1;$w<=$ncampos;++$w){
                 
                echo("<td>");
                echo $re[$w-1]," ";
                
            }
                echo("<td>");
                
              
                
                echo("</tr>");
            echo "</tbody>";
           
        }
    }
    public function Listarb($sql7){
        $r=mysqli_query($this->con,$sql7);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){
            echo ("<tbody>");
            echo("<tr>");
            
            for($w=1;$w<=$ncampos;++$w){                 
                echo("<td>");
                echo $re[$w-1]," ";                
            }
                echo("<td>");
                
             
                 echo "<a href='imprimirb.php?clave=$re[0]'>Imprimir</a><br>";
                 echo "<a href='Editarb.php?clave=$re[0]'>Editar</a><br>";
                 echo "<a href='eliminarb.php?clave=$re[0]' onclick='return confirm(\"¿Estás seguro que deseas eliminar la fila?\")'>Eliminar</a><br>";

                
                echo("</tr>");
            echo "</tbody>";
           
        }
    }

    public function Listarc($sql8){
        $r=mysqli_query($this->con,$sql8);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){
            echo ("<tbody>");
            echo("<tr>");
            
            for($w=1;$w<=$ncampos;++$w){                 
                echo("<td>");
                echo $re[$w-1]," ";                
            }
                echo("<td>");
                
             
                 echo "<a href='imprimirc.php?clave=$re[0]'>Imprimir(sin plantila)</a><br>";
                 echo "<a href='EditarC.php?clave=$re[0]'>Editar</a><br>";
                 echo "<a href='eliminarC.php?clave=$re[0]' onclick='return confirm(\"¿Estás seguro que deseas eliminar la fila?\")'>Eliminar</a><br>";
                echo("</tr>");
            echo "</tbody>";
           
        }
    }
    public function Listarm($sql9){
        $r=mysqli_query($this->con,$sql9);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){
            echo ("<tbody>");
            echo("<tr>");
            
            for($w=1;$w<=$ncampos;++$w){                 
                echo("<td>");
                echo $re[$w-1]," ";                
            }
                echo("<td>");
                
             
                 echo "<a href='imprimirm.php?clave=$re[0]'>Imprimir</a><br>";
                 echo "<a href='EditarM.php?clave=$re[0]'>Editar</a><br>";
                 echo "<a href='eliminarM.php?clave=$re[0]' onclick='return confirm(\"¿Estás seguro que deseas eliminar la fila?\")'>Eliminar</a><br>";
                echo("</tr>");
            echo "</tbody>";
           
        }
    }


    public function ListarPa($sql10){
        $r=mysqli_query($this->con,$sql10);
        $ncampos=mysqli_num_fields($r);
        while ($re=mysqli_fetch_array($r)){           
            echo ("<tbody>");
            echo("<tr>");
            for($w=1;$w<=$ncampos;++$w){                
                echo("<td>");
                echo $re[$w-1]," ";                
            }
                
            echo("</tr>");
            echo "</tbody>";
            }
        }

         public function Cerrar() {
        mysqli_close($this->con);
    }

    public function getCon() {
        return $this->con;
    }
    }
   

?>