<?php
require_once '../modelo/Conexion.php';
$pdo = Conexion::conectar();
$salt = "clave_secreta_2026";

$exportar = isset($_GET['exportar']) && $_GET['exportar'] == 'excel';
if ($exportar) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=reporte_inscritos.xls");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inscritos</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .valido { background-color: #d4edda; } 
        .corrupto { background-color: #f8d7da; }
        .btn-export { margin-bottom: 20px; display: inline-block; padding: 10px; background: #28a745; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Reporte de Inscritos</h1>
    <a href="reporte.php?exportar=excel" class="btn-export">Descargar en Excel</a>

    <table border="1">
        <tr>
            <th>Nombre</th><th>Apellido</th><th>Correo</th><th>Temas</th><th>Estado</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM inscritos");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $datos = $row['nombre'] . $row['apellido'] . $row['correo'] . $row['celular'] . $row['sexo'];
            $firma_calculada = hash('sha256', $datos . $salt);
            
            $es_valido = ($row['firma_digital'] === $firma_calculada);
            $clase = $es_valido ? 'valido' : 'corrupto';

            $sqlTemas = "SELECT a.nombre FROM areas_interes a 
                         JOIN inscrito_areas ia ON a.id = ia.area_interes_id 
                         WHERE ia.inscriptor_id = ?";
            $stmtTemas = $pdo->prepare($sqlTemas);
            $stmtTemas->execute([$row['id']]);
            $listaTemas = implode(", ", $stmtTemas->fetchAll(PDO::FETCH_COLUMN));

            echo "<tr class='$clase'>";
            echo "<td>{$row['nombre']}</td><td>{$row['apellido']}</td><td>{$row['correo']}</td>";
            echo "<td>$listaTemas</td><td>" . ($es_valido ? 'Íntegro' : 'Corrupto') . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>