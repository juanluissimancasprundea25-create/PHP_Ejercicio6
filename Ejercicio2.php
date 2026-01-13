<?php
// Condiciones para que el nombre y el correo no se pongan en blanco
function guardarUsuario($nombre, $email) {
    if (empty(trim($nombre))) {
        throw new Exception("No puedes dejar vacio el apartado de nombre");
    }
    if (empty($email) || strpos($email, '@') === false) {
        throw new Exception("No puedes dejar vacio el apartadod del correo");
    }
    $fecha = date('d-m-Y H:i:s');
    $linea = "$fecha | $nombre | $email\n";
    // con el FILE_APPEND creamos el archivo si este no existe 
    if (file_put_contents('usuarios.txt', $linea, FILE_APPEND) === false) {
        throw new Exception("No se pudo escribir en el archivo 'usuarios.txt'.");
    }
}
// Probamos unos datos de ejemplo
try {
    $nombre = "Juan Luis";
    $email = "juanluissimancasprundea@gmail.com";
    guardarUsuario($nombre, $email);
    echo "Hemos guardado tu usuario\n";
} catch (Exception $e) {
    $mensaje = "[" . date('d-m-Y H:i:s') . "] Ha habido un error a la hora de guardar el usuario: " . $e->getMessage() . "\n";
    file_put_contents('errores.log', $mensaje, FILE_APPEND);
    echo "No se pudo guardar el usuario ;-;\n";
}
