<?php

if(!empty($_POST["btnRegistrar"])){
    if (!empty($_POST["nombre"]) and !empty($_POST["carrera"]) and !empty($_POST["nacimiento"]) and !empty($_FILES["foto"]["name"])){
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $carrera = $_POST["carrera"];
        $nacimiento = $_POST["nacimiento"];
        $foto = $_FILES["foto"]["name"];
        $tmp_name = $_FILES["foto"]["tmp_name"];
        $folder = "uploads/" .$foto;
        $sql = $conexion->query(" update estudiantes set nombre='$nombre', carrera='$carrera', nacimiento='$nacimiento', foto='uploads/$foto' where id=$id ");
        if($sql){
            header("location:index.php");
        }else
            echo "error modificar producto";
    }else{
        echo "campos vacios";
    }
}

?>