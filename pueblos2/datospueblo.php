<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $accion = $_POST['btn'];

    // Variables básicas
    if (isset($_POST['nombre'])) {
        $nombre = $_POST['nombre'];
    } else {
        $nombre = '';
    }

    if (isset($_POST['provincia'])) {
        $provincia = $_POST['provincia'];
    } else {
        $provincia = '';
    }

    if (isset($_POST['playa'])) {
        $playa = $_POST['playa'];
    } else {
        $playa = "No";
    }

    // Transportes
    $transportes = array();
    if (isset($_POST['transporte'])) {
        foreach ($_POST['transporte'] as $t) {
            $transportes[] = $t;
        }
    }

    $frasesTransportes = "";
    if (count($transportes) > 0) {
        $frasesTransportes = "El transporte que tiene es: ";
        for ($i = 0; $i < count($transportes); $i++) {
            $frasesTransportes .= $transportes[$i];
            if ($i < count($transportes) - 1) {
                $frasesTransportes .= ", ";
            }
        }
    } else {
        $frasesTransportes = "No tiene transporte público";
    }

    // Servicios
    $servicios = array();
    if (isset($_POST['servicios'])) {
        foreach ($_POST['servicios'] as $s) {
            $servicios[] = $s;
        }
    }

    $frasesServicios = "";
    if (count($servicios) > 0) {
        $frasesServicios = "y entre los servicios que tiene están: ";
        for ($i = 0; $i < count($servicios); $i++) {
            $frasesServicios .= $servicios[$i];
            if ($i < count($servicios) - 1) {
                $frasesServicios .= ", ";
            }
        }
    } else {
        $frasesServicios = "No tiene servicios";
    }

    // Guardar datos en archivo
    if ($accion == "Enviar datos") {
        $archivo = fopen("datos.txt", "a");
        fwrite($archivo, "$nombre,$provincia,$playa," . implode("|", $transportes) . "," . implode("|", $servicios) . "\n");
        fclose($archivo);

        echo "Datos guardados correctamente.<br>";
        echo "El pueblo <b>$nombre</b> pertenece a la provincia de <b>$provincia</b> y $playa.<br>";
        echo "$frasesTransportes<br>";
        echo "$frasesServicios<br>";
        echo "<a href='pueblos.html'>Volver</a>";
    }

    // Mostrar pueblos registrados
    if ($accion == "Pueblos registrados") {
        if (file_exists("datos.txt")) {
            $lineas = file("datos.txt");
            foreach ($lineas as $linea) {
                $datos = explode(",", $linea);
                echo "Nombre: <b>$datos[0]</b>, Provincia: <b>$datos[1]</b>, Playa: <b>$datos[2]</b><br>";
            }
        } else {
            echo "No hay pueblos registrados.<br>";
        }
        echo "<a href='pueblos.html'>Volver</a>";
    }

    // Estadísticas
    if ($accion == "Estadisticas") {
        if (file_exists("datos.txt")) {
            $lineas = file("datos.txt");
            $contadorProvincias = array();
            $contadorPlayas = 0;

            foreach ($lineas as $linea) {
                $datos = explode(",", $linea);
                $prov = $datos[1];
                $tienePlaya = $datos[2];

                // Contar provincias
                if (isset($contadorProvincias[$prov])) {
                    $contadorProvincias[$prov] += 1;
                } else {
                    $contadorProvincias[$prov] = 1;
                }

                // Contar playas
                if ($tienePlaya == "Sí") {
                    $contadorPlayas += 1;
                }
            }

            foreach ($contadorProvincias as $prov => $cantidad) {
                echo "Provincia <b>$prov</b> tiene <b>$cantidad</b> pueblos.<br>";
            }
            echo "Número de pueblos con playa: <b>$contadorPlayas</b><br>";
        } else {
            echo "No hay datos para calcular estadísticas.<br>";
        }
        echo "<a href='pueblos.html'>Volver</a>";
    }
}
?>