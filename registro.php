<?php
if(!empty($_POST["btnRegistrar"])) {
    if (!empty($_POST["nombre"]) and !empty($_POST["carrera"]) and !empty($_POST["nacimiento"]) and !empty($_FILES["foto"]["name"])){
        $nombre = $_POST["nombre"];
        $carrera = $_POST["carrera"];
        $nacimiento = $_POST["nacimiento"];
        $foto = $_FILES["foto"]["name"];
        $tmp_name = $_FILES["foto"]["tmp_name"];
        $folder = "uploads/" .$foto;


        if(move_uploaded_file($tmp_name, $folder)){
            $sql = $conexion->query
            ("insert into estudiantes(nombre, carrera, nacimiento, foto) VALUES
            ('$nombre', '$carrera', '$nacimiento', '$folder')
            ");

            if($sql){
                header("Location: index.php?msg=ok");
                exit();
            }else
                echo 'error al registrar';        
        }else
            echo 'error al subir imagen';
        
    }else
        echo '<div class="alert alert-warning">Llena datos</div>';
}
?>