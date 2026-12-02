<?php
$archivo = 'incidencias.json';
$incidencias = [];
//volvemos a hacer la comprobacion
if (file_exists($archivo)) {
    $contenido = file_get_contents($archivo);
    $incidencias = json_decode($contenido, true) ?? [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Viogen - Listado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h1>Listado de Incidencias</h1>
        <!--comprobamos si esta vacio -->
        <?php if (empty($incidencias)): ?>
            <p>No hay incidencias registradas.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Víctima</th>
                        <th>Agresor</th>
                        <th>Fecha</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- recorremos las incidencias -->
                    <?php foreach ($incidencias as $incidencia): ?>
                        <tr> <!-- las pintamos -->
                            <td><?= htmlspecialchars($incidencia['victima'] !== '' ? $incidencia['victima'] : 'Desconocida/o') ?></td>
                            <td><?= htmlspecialchars($incidencia['agresor'] !== '' ? $incidencia['agresor'] : 'Desconocida/o') ?></td>
                            <td><?= htmlspecialchars($incidencia['fecha']) ?></td>
                            <td><?= nl2br(htmlspecialchars($incidencia['descripcion'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="index.php" class="btn btn-secundario">Volver</a></p>
    </div>
</body>
</html>