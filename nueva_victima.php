<?php
$nombre = '';
$apellidos = '';
$telefono = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($nombre === '') {
        $errores['nombre'] = 'El nombre es obligatorio';
    }
    if ($apellidos === '') {
        $errores['apellidos'] = 'los apellido son obligatorios';
    }
    if ($telefono === '') {
        $errores['telefono'] = 'el telefono es obligatorioe';
    }

    if (empty($errores)) {
        $archivo = 'victimas.csv';
        $contenido = '';
        $id = 1;

        if (file_exists($archivo)) {
            $contenido = file_get_contents($archivo);
            $lineas = explode("\n", trim($contenido));
            if ($lineas[0] !== '') {
                $id = count($lineas) + 1;
            }
        }

        $contenido .= "$id;$nombre;$apellidos;$telefono\n";
        file_put_contents($archivo, $contenido);

        header("Location: incidencia.php?victima=$nuevaVictima");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Viogen - Nueva Víctima</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h1>Registrar Nueva Víctima</h1>

        <form action="" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nombre) ?>">
            <?php if (isset($errores['nombre'])): ?>
                <p class="error"><?= $errores['nombre'] ?></p>
            <?php endif; ?>

            <label for="apellidos">Apellidos:</label>
            <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($apellidos) ?>">
            <?php if (isset($errores['apellidos'])): ?>
                <p class="error"><?= $errores['apellidos'] ?></p>
            <?php endif; ?>

            <label for="telefono">Teléfono:</label>
            <input type="text" name="telefono" id="telefono" value="<?= htmlspecialchars($telefono) ?>">
            <?php if (isset($errores['telefono'])): ?>
                <p class="error"><?= $errores['telefono'] ?></p>
            <?php endif; ?>

            <button type="submit" class="btn">Registrar</button>
            <a href="incidencia.php" class="btn btn-secundario">Cancelar</a>
        </form>
    </div>
</body>
</html>