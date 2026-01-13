<?php
function contarLineas($archivo) {
    if (!file_exists($archivo)) {
        throw new Exception("El archivo '$archivo' no existe");
    }
    // Funcion para ver si esta vacio o no el archivo

    $contenido = file_get_contents($archivo);
    if (empty(trim($contenido))) {
        return 0; 
    }
    // Funcion que cuenta las lineas del archivo 
    
    $lineas = file($archivo);
    return count($lineas);
}
try {
    $archivo = 'usuarios.txt';
    if (!file_exists($archivo)) {
        throw new Exception("El archivo '$archivo' no existe");
    }
    $numLineas = contarLineas($archivo);
    if ($numLineas === 0) {
        echo "Ese archivo esta vacio :)\n";
    } else {
        echo "El archivo tiene esta cantidad de lineas : $numLineas\n";
    }
} catch (Exception $e) {
    $mensaje = "[" . date('d-m-Y H:i:s') . "] Error: " . $e->getMessage() . "\n";
    file_put_contents('errores.log', $mensaje, FILE_APPEND);
    echo "No se ha podido abrir el archivo , sorry T.T\n";
}
