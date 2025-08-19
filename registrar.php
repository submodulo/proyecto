<?php
// Datos de conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$baseDeDatos = "inventario";

// Crear conexión
$conn = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recibir los datos del formulario
$nombre = $_POST['nombre'];
$localidad = $_POST['localidad'];
$edad = $_POST['edad'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];

// Insertar los datos en la tabla
$sql = "INSERT INTO usuarios (nombre, localidad, edad, fecha_nacimiento)
        VALUES ('$nombre', '$localidad', $edad, '$fecha_nacimiento')";

if ($conn->query($sql) === TRUE) {
    echo "Registro guardado correctamente.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
 
// Cerrar conexión
$conn->close();
?>