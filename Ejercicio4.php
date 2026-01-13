<?php
function buscarPalabra($archivo, $palabra) {
    if (!file_exists($archivo)) {
        throw new Exception("El archivo '$archivo' no existe");
    }
    if (empty(trim($palabra))) {
        throw new Exception("La palabra que quieres buscar no puedes ser algo vacio");
    }
    $contenido = file_get_contents($archivo);
    // Convertimos en minusculas la palabra para no confundirse con alguna mayuscula rara

    $conteo = substr_count(strtolower($contenido), strtolower($palabra));
    return $conteo;
}
try {
    $archivo = 'texto.txt';
    $palabra = 'Hola';
    $veces = buscarPalabra($archivo, $palabra);
    echo "La palabra '$palabra' aparece $veces veces.\n";
} catch (Exception $e) {
    $mensaje = "[" . date('d-m-Y H:i:s') . "] Error en busqueda: " . $e->getMessage() . "\n";
    file_put_contents('errores.log', $mensaje, FILE_APPEND);
    echo "No se ha podido hacer la busqueda de tu palabra\n";
}
