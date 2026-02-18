<?php 
session_start(); 
include("../conexion.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca - Inicio</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../main_style.css">
    
    <script src='https://www.gstatic.com/charts/loader.js'></script>
    <script type="text/javascript">
        google.charts.load('current', {'packages': ['corechart']});
        google.charts.setOnLoadCallback(drawCharts);

        function drawCharts() {
            // Gráfico 1: Libros
            var data1 = google.visualization.arrayToDataTable([
                ['Libro', 'Solicitudes'],
                <?php 
                $res1 = $conn->query("SELECT libro.nombre_libro, COUNT(prestamo.id_prestamo) as total FROM libro JOIN prestamo ON libro.codigo_libro = prestamo.codigo_libro GROUP BY 1 LIMIT 5");
                if($res1 && $res1->num_rows > 0){
                    while($r1 = $res1->fetch_assoc()) echo "['".addslashes($r1['nombre_libro'])."', ".(int)$r1['total']."],";
                } else { echo "['Sin datos', 0]"; }
                ?>
            ]);
            new google.visualization.PieChart(document.getElementById('chart_libros')).draw(data1, {
                title: 'Libros más Solicitados',
                colors: ['#346188', '#5a7d9a', '#808080', '#cccccc']
            });

            // Gráfico 2: Roles
            var data2 = google.visualization.arrayToDataTable([
                ['Rol', 'Total', { role: 'style' }],
                <?php
                $res2 = $conn->query("SELECT tp.rol, COUNT(pr.id_prestamo) as total FROM prestamo pr INNER JOIN persona p ON p.cedula_persona = pr.cedula_persona INNER JOIN tipo_persona tp ON p.id_tipo_persona = tp.id_tipo_persona GROUP BY 1");
                if($res2 && $res2->num_rows > 0){
                    while($r2 = $res2->fetch_assoc()) echo "['".$r2['rol']."', ".(int)$r2['total'].", '#346188'],";
                } else { echo "['Sin datos', 0, '#808080']"; }
                ?>
            ]);
            new google.visualization.BarChart(document.getElementById('chart_roles')).draw(data2, {
                title: 'Préstamos por Categoría',
                legend: 'none'
            });
        }
    </script>
</head>
<body>

    <?php 
    include("../login/cabeza.php"); 
    include("../botones.php");
    if(function_exists('cabezera')) cabezera(); 
    if(function_exists('botones')) botones(); 
    ?>

    <div class="table-container">
        <center><h2>Préstamos Activos Del Mes</h2></center>
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>C.I. Persona</th>
                    <th>Libro</th>
                    <th>Entrega</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $mes = date('m');
                $sql = "SELECT * FROM prestamo WHERE MONTH(fecha_entrega) = $mes";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>#{$row['id_prestamo']}</td>
                            <td>{$row['cedula_persona']}</td>
                            <td>{$row['codigo_libro']}</td>
                            <td>" . date('d/m/Y', strtotime($row['fecha_entrega'])) . "</td>
                            <td>
                                <a href='modificar.php?id_prestamo={$row['id_prestamo']}' style='color:#346188; font-weight:bold;'>Editar</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="charts-wrapper">
        <div id="chart_libros" class="chart-card" style="width: 450px; height: 300px;"></div>
        <div id="chart_roles" class="chart-card" style="width: 450px; height: 300px;"></div>
    </div>

    <footer style="background: #346188; color: white; padding: 15px; text-align: center; margin-top: 20px;">
        © BIBLIOTECA 2023
    </footer>

</body>
</html>