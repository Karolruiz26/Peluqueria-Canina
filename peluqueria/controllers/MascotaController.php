<?php
require_once '../config/db.php';
require_once '../models/Mascota.php';

$obj = new Mascota($conexion);
$accion = $_REQUEST['accion'] ?? '';

if ($accion == 'guardar') {
    $obj->registrar(
        $_POST['nombre'], 
        $_POST['raza'], 
        $_POST['dueño'], 
        $_POST['telefono'], 
        $_POST['fecha_turno'], 
        $_POST['hora_turno']
    );
    header("Location: ../views/ver_lista.php");

} elseif ($accion == 'actualizar') {
    $obj->actualizar(
        $_POST['id'], 
        $_POST['nombre'], 
        $_POST['raza'], 
        $_POST['dueño'], 
        $_POST['telefono'], 
        $_POST['fecha_turno'], 
        $_POST['hora_turno']
    );
    header("Location: ../views/ver_lista.php");

} elseif ($accion == 'eliminar') {
    $obj->eliminar($_GET['id']);
    header("Location: ../views/ver_lista.php");
}
?>