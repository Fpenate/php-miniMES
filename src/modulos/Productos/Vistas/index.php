<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo Productos - Prueba</title>
</head>
<body>
    <h1>Prueba del módulo Productos</h1>
    <p>Datos obtenidos desde <code>Modulos\Productos</code>:</p>
    <ul>
        <?php foreach ($registros as $registro): ?>
            <li>
                <strong>ID:</strong> <?= esc($registro['id']) ?> —
                <strong>Mensaje:</strong> <?= esc($registro['mensaje']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>