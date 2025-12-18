<?php
    include 'conexion.php';
    include 'actualizar.php';
    $id = $_GET["id"];
    $sql = $conexion->query(" select * from  estudiantes where id=$id ");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <form method="POST" class='col-4 m-4' enctype='multipart/form-data'>
            <h1>Formulario de Editar</h1>
            <input type="hidden" name='id' value="<?= $_GET["id"] ?>">
            <?php
            while($datos = $sql->fetch_object()) { ?>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name='nombre' value=<?= $datos->nombre ?>>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Carrera</label>
                    <input type="text" class="form-control" name='carrera' value=<?= $datos->carrera ?>>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nacimiento</label>
                    <input type="date" class="form-control" name='nacimiento' value=<?= $datos->nacimiento ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto actual</label><br>
                    <img src="<?= $datos->foto ?>" width="150" class="img-fluid mb-2"><br>

                    <label class="form-label">Subir nueva foto (opcional)</label>
                    <input type="file" class="form-control" name="foto" accept="image/*">
                </div>
            <?php }
            ?>
            <button type="submit" class="btn btn-primary" name='btnRegistrar' value='ok'>Actualizar</button>
        </form>
</body>
</html>