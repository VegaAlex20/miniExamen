<?php
    include "conexion.php";
    include "registro.php";
    include "eliminar.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./estilos.css">
</head>

<body>
    <h1 class="text-center text-secondary p-3">Crud de estudiantes</h1>

    <table class="table">
        <thead>
            <tr>
            <th scope="col">#id</th>
            <th scope="col">nombre</th>
            <th scope="col">carrera</th>
            <th scope="col">nacimiento</th>
            <th scope="col">foto</th>
            <th scope="col">acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = $conexion->query('select * from estudiantes');
            while($datos = $sql->fetch_object()) { ?>
            <tr>
                <td><?= $datos->id?></td>
                <td><?= $datos->nombre?></td>
                <td><?= $datos->carrera?></td>
                <td><?= $datos->nacimiento?></td>
                <td><img src="<?= $datos->foto?>" alt="" class='img-fluid imagenT'></td>
                <td>
                    <a href="editar.php?id=<?= $datos->id?>" class='btn btn-primary'>✏️</a>
                    <a href="indexx.php?id=<?= $datos->id ?>" class='btn btn-primary'>❌</a>
                </td>
            </tr>
            
            <?php }
            ?>
            
        </tbody>
        </table>

        <form method="POST" class='col-4 m-4' enctype='multipart/form-data'>
            <h1>Formulario de registro</h1>
            
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nombre</label>
                <input type="text" class="form-control" name='nombre'>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Carrera</label>
                <input type="text" class="form-control" name='carrera'>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nacimiento</label>
                <input type="date" class="form-control" name='nacimiento'>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Foto</label>
                <input type="file" class="form-control" name='foto' accept='image/*'>
            </div>
            <button type="submit" class="btn btn-primary" name='btnRegistrar' value='ok'>Registrar</button>
        </form>

</body>
</html>