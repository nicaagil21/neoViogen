<?php 
    //leo las victimas del csv y las meto en un array normal
    $victimas = [];
    if (file_exists('victimas.csv')) {
        $texto = trim(file_get_contents('victimas.csv'));
        if ($texto !== '') {
            $victimas = explode("\n", $texto);
        }
    }

    //leo los agresores del txt y los meto en otro array igual que las victimas
    $agresores = [];
    if (file_exists('agresores.txt')) {
        $textoAgresores = trim(file_get_contents('agresores.txt'));
        if ($textoAgresores !== '') {
            $agresores = explode("\n", $textoAgresores);
        }
    }

    //cojo la victima y el agresor que vengan marcados del formulario o de la url
    $nombreCompletoVictima = $_POST['nombreCompletoVictima'] ?? $_GET['victima'] ?? '';
    $nombreCompletoAgresor = $_POST['nombreCompletoAgresor'] ?? $_GET['agresor'] ?? '';
    $fechaIncidencia = '';
    $descripcionIncidencia = '';
    $errores = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
        $nombreCompletoAgresor = trim($_POST['nombreCompletoAgresor'] ?? '');
        $fechaIncidencia = trim($_POST['fechaIncidencia'] ?? '');
        $descripcionIncidencia = trim($_POST['descripcionIncidencia'] ?? '');

        //mb_strlen cuenta los caracteres, como esta < 10 da un error
        if (mb_strlen($descripcionIncidencia) < 10) {
            $errores['descripcion'] = 'La descripcion debe tener al menos 10 caracteres';
        }

        //inicializo date time y pongo un formato
        $fechaObj = DateTime::createFromFormat('Y-m-d', $fechaIncidencia);
        //esto es para tener instanciada la fecha de hoy para usarla 
        $hoy = new DateTime('today');

        
        //si se sale de la ragla no funciona
        if(!$fechaObj || $fechaObj->format('Y-m-d') !== $fechaIncidencia){
            $errores['fecha'] = 'debes introducir una fecha valida';
            //si se pasa de la fecha de hoy da otro error.
        } elseif($fechaObj > $hoy){
            $errores['fecha'] = 'la fecha no puede ser futura';
        }

        //bloque para meterlo en el json, gran ayuda de la ia en esto

        //si el array de errores inicializado arriba crea una variable de las incidencias y un array de las mismas
        if(empty($errores)){
            $archivo = 'incidencias.json';
            $incidencias = [];

            //esto comprueba si el archivo existe, lee los contenidos y el decode no tengo muy claro para que funciona, creo que es para llevarlo a string
            if(file_exists($archivo)) {
                $contenido = file_get_contents($archivo);
                $incidencias = json_decode($contenido, true) ?? [];
            }   

            //rellena el array incidencias con los campos del formulario

            $incidencias[] = [
                'victima' => $nombreCompletoVictima,
                'agresor' => $nombreCompletoAgresor,
                'fecha' => $fechaIncidencia,
                'descripcion' => $descripcionIncidencia
            ];

            //JSON_PRETTY_PRINT no lo he visto en los apuntes, lo he sacado de la ia, es para que me lo saque bonito si no me equivoco.
            file_put_contents($archivo, json_encode($incidencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        }
    }
?>

<!DOCTYPE html>
<html lang="es">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neo Viogen</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>  <!-- 
formulario con php metido dentro con htmlspecialchars por si acaso hay caracteres raros
-->
    <div class="contenedor">
        <form action="" method="POST">
            <label for="nombreCompletoVictima">Victima</label>
            <!-- desplegable que recorre el array de victimas y deja marcada la que toque -->
            <div class="fila-select">
                <select name="nombreCompletoVictima" id="nombreCompletoVictima">
                    <option value="">Selecciona una victima</option>
                    <?php foreach ($victimas as $victima): ?>
                        <?php $victima = trim($victima); ?>
                        <option value="<?= htmlspecialchars($victima) ?>" <?= ($nombreCompletoVictima === $victima) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($victima) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <!-- enlace para ir a crear una victima nueva -->
                <a href="nueva_victima.php" class="btn btn-secundario">Nueva</a>
            </div>

            <label for="nombreCompletoAgresor">Agresor</label>
            <!-- desplegable que recorre el array de agresores y deja marcado el que toque -->
            <div class="fila-select">
                <select name="nombreCompletoAgresor" id="nombreCompletoAgresor">
                    <option value="">Selecciona un agresor</option>
                    <?php foreach ($agresores as $agresor): ?>
                        <?php $agresor = trim($agresor); ?>
                        <option value="<?= htmlspecialchars($agresor) ?>" <?= ($nombreCompletoAgresor === $agresor) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($agresor) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <!-- enlace para ir a crear un agresor nuevo -->
                <a href="nuevo_agresor.php" class="btn btn-secundario">Nuevo</a>
            </div>

            <label for="fechaIncidencia">Fecha de la incidencia</label>
            <input type="date" name="fechaIncidencia" id="fechaIncidencia" value="<?= htmlspecialchars($fechaIncidencia) ?>">
            <?php if (isset($errores['fecha'])): ?>
                <p class="error"><?= $errores['fecha'] ?></p>
            <?php endif; ?>

            <label for="descripcionIncidencia">Descripcion de la incidencia</label>
            <textarea name="descripcionIncidencia" id="descripcionIncidencia"><?= htmlspecialchars($descripcionIncidencia) ?></textarea>
            <?php if (isset($errores['descripcion'])): ?>
                <p class="error"><?= $errores['descripcion'] ?></p>
            <?php endif; ?>

            <button type="submit" class="btn">Enviar informe.</button>
            <a href="index.php" class="btn btn-secundario">Volver</a>
        </form>
    </div>
</body>
</html>