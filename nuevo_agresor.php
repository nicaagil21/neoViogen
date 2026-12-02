<?php
$nombre = '';
$apellidos = '';
$descripcion = '';
$errores = [];

$victimaPrevia = $_GET['victima'] ?? $_POST['victimaPrevia'] ?? '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if($nombre === ''){
        $errores['nombre'] = 'nombre obligatorio';
    }
    if($apellidos === ''){
        $errores['apellidos'] = 'Los apellidos son on';

    }

    if($descripcion === ''){
        $errores['descripcion'] = 'la descripcion es obligatoria';

    }

    if(empty($errores)) {
        $archivo = 'agresores.txt';
        $contenido = '';

        if(file_exists($archivo)){
            $contenido = file_get_contents($archivo);
        }

        $nuevoAgresor = "$nombre $apellidos | $descripcion";
        $contenido = $contenido . $nuevoAgresor . "\n";
        file_put_contents($archivo, $contenido);

        header("Location: incidencia.php?agresor=$nuevoAgresor&victima=$victimaPrevia");
        exit;
    }
    }
    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Viogen - Nuevo Agresor</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <form action="" method="POST">
            <input type="hidden" name="victimaPrevia" value="<?= htmlspecialchars($victimaPrevia) ?>">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nombre) ?>">
            <?php if (isset($errores['nombre'])): ?>
                <p class="error"><?= $errores['nombre'] ?></p>
            <?php endif; ?>

            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($apellidos) ?>">
            <?php if (isset($errores['apellidos'])): ?>
                <p class="error"><?= $errores['apellidos'] ?></p>
            <?php endif; ?>

            <label for="descripcion">Descripcion</label>
            <textarea name="descripcion" id="descripcion"><?= htmlspecialchars($descripcion) ?></textarea>
            <?php if (isset($errores['descripcion'])): ?>
                <p class="error"><?= $errores['descripcion'] ?></p>
            <?php endif; ?>

            <button type="submit" class="btn">Registrar</button>
            <a href="incidencia.php?victima=<?= htmlspecialchars($victimaPrevia) ?>" class="btn btn-secundario">Cancelar</a>
        </form>
    </div>
</body>
</html>