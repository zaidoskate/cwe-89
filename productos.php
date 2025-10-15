<?php
include_once('tienda.php');  // Incluye el archivo tienda.php dentro de este
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de productos de informática</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="m-4">
    <h2>
        Tienda de productos de informática 
        <small class="text-muted fs-5">Universidad Veracruzana</small>
    </h2>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detalles</li>
        </ol>
    </nav>

<?php
// Crea el objeto que tiene las funciones de conexión a MySQL
$tienda = new Tienda();
// Se obtiene la conexión
$mysqli = $tienda->obten_conexion();

// Obtenemos todos los productos de un fabricante específico
$consulta = "SELECT * FROM producto WHERE id_fabricante=" . $_GET["id"];

// Se ejecuta la consulta
$sentencia = $mysqli->multi_query($consulta);
// Aquí queda el resultado
$resultado = $mysqli->store_result();

echo "<h5>Productos del fabricante</h5>";
echo "<p>La consulta devolvió " . $resultado->num_rows . " registros.</p>";

$i = 0;

echo '<table class="table table-sm table-striped table-bordered">';

// Recorremos para ir fila x fila
while ($fila = $resultado->fetch_assoc()) {
    if ($i == 0) {
        // Imprimimos los encabezados
        echo "<thead><tr>";
        foreach (array_keys($fila) as $columna) {
            echo "<th>{$columna}</th>";
        }
        echo "</tr></thead><tbody>";
    }

    // Imprimimos los datos
    echo "<tr>";
    foreach ($fila as $dato) {
        echo "<td>{$dato}</td>"; // También se puede acceder $fila["id"]
    }
    echo "</tr>";

    $i++;
}

echo "</tbody></table>";
?>
</body>
</html>
