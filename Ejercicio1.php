<?php
// Funciones para leer el archivo y saber si se puede leer
function leerArchivoSeguro($nombre) {
    if (!file_exists($nombre)) {
        throw new Exception("El archivo '$nombre' no existe");
    }
    if (!is_readable($nombre)) {
        throw new Exception("El archivo '$nombre' no se puede leer");
    }
    return file_get_contents($nombre);
}
try {
    $contenido = leerArchivoSeguro('notas.txt');
    echo "El contenido del archivo es:\n" . $contenido;
    // Funcion en la que escribimos el error con un mensaje amistoso y apuntamos la hora del error
    
} catch (Exception $e) {
    $mensaje = "[" . date('d-m-Y H:i:s') . "] Error: " . $e->getMessage() . "\n";
    file_put_contents('errores.log', $mensaje, FILE_APPEND);
    echo "No se puede leer el archivo , sorry :(\n";
}
