<?php

$conexion = mysqli_connect("localhost", "root", "", "empresa");

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$celular = $_POST['celular'];
$email = $_POST['email'];

$sql = "INSERT INTO proveedores(nombre, direccion, telefono, celular, email)
VALUES ('$nombre', '$direccion', '$telefono', '$celular', '$email')";

if(mysqli_query($conexion, $sql)){
    echo "Proveedor guardado correctamente";
}else{
    echo "Error: " . mysqli_error($conexion);
}

?>