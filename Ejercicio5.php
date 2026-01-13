<?php
function agregarTarea($texto) {
    // Comprobamos si el archivo esta vacio o no 

    if (empty(trim($texto))) {
        throw new Exception("El contenido del archivo no puede estar en blanco");
    }
    $fecha = date('d-m-Y H:i:s');
    $linea = "$fecha | $texto\n";
    if (file_put_contents('tareas.txt', $linea, FILE_APPEND) === false) {
        throw new Exception("No se pudo guardar la tarea.");
    }
}
function listarTareas() {
    // Comprobamos si el archivo tareas existe , si existe continuamos con el codigo , si no creamos un archivo tareas.txt

    if (!file_exists('tareas.txt')) {
        touch('tareas.txt'); 
        echo "No tienes ninguna tarea\n";
        return;
    }
    $archivo = fopen('tareas.txt', 'r');
    if (!$archivo) {
        throw new Exception("No se ha podido leer las tareas");
    }
    $hayTareas = false;
    while (($linea = fgets($archivo)) !== false) {
        echo trim($linea) . "\n";
        $hayTareas = true;
    }
    fclose($archivo);
    if (!$hayTareas) {
        echo "No tienes ninguna tarea\n";
    }
}
// Prueba para ver si funciona
$opcion = 'listar';
try {
    switch ($opcion) {
        case 'agregar':
            $tarea = "Comprar pan";
            agregarTarea($tarea);
            echo "Hemos agregado la tarea\n";
            break;
        case 'listar':
            listarTareas();
            break;
        case 'salir':
            echo "Bye bye\n";
            break;
        default:
            echo "Esa opcion no sirve , intenta otra : D\n";
    }
} catch (Exception $e) {
    $mensaje = "[" . date('d-m-Y H:i:s') . "] Ha pasado un error a la hora de ver las tareas: " . $e->getMessage() . "\n";
    file_put_contents('errores.log', $mensaje, FILE_APPEND);
    echo "No hemos podido gestionar las tareas :(\n";
}
