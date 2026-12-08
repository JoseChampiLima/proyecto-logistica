
<?php
$host = getenv('DB_HOST');
$db = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($host, $user, $pass, $db, 3306);

if ($conn->connect_error) {
    http_response_code(500);
    die('Error de conexión: ' . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');

$res = $conn->query('SELECT codigo, cliente, origen, destino, peso, costo,
                     estado, fecha_envio FROM envios ORDER BY id');

$envios = $res->fetch_all(MYSQLI_ASSOC);
$conn->close();

$conteo = [
    'Entregado' => 0,
    'En tránsito' => 0,
    'Pendiente' => 0
];

foreach ($envios as $e) {
    if (isset($conteo[$e['estado']])) {
        $conteo[$e['estado']]++;
    }
}

$h = fn($v) => htmlspecialchars((string)$v);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de envíos</title>
</head>
<body>

    <h1>Logística Integral Perú</h1>

    <p>
        Total: <?= count($envios) ?>
        | Entregados: <?= $conteo['Entregado'] ?>
        | En tránsito: <?= $conteo['En tránsito'] ?>
        | Pendientes: <?= $conteo['Pendiente'] ?>
    </p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Código</th>
            <th>Cliente</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Peso</th>
            <th>Costo (S/)</th>
            <th>Estado</th>
            <th>Fecha</th>
        </tr>

        <?php foreach ($envios as $e): ?>
        <tr>
            <td><?= $h($e['codigo']) ?></td>
            <td><?= $h($e['cliente']) ?></td>
            <td><?= $h($e['origen']) ?></td>
            <td><?= $h($e['destino']) ?></td>
            <td><?= $h($e['peso']) ?></td>
            <td><?= $h($e['costo']) ?></td>
            <td><?= $h($e['estado']) ?></td>
            <td><?= $h($e['fecha_envio']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="index.html">Volver</a></p>

</body>
</html>
