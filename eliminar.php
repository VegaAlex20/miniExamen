<?php
if(!empty($_GET["id"])){
    $id = $_GET["id"];
    $sql = $conexion->query(" delete from estudiantes where id=$id ");
    if($sql){
        echo "perosna eliminada";
    }else{
        echo "fallo eliminar";
    }
}
?>