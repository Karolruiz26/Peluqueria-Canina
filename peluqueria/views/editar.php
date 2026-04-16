<?php
// 1. Cargamos la conexión y el modelo
require_once '../config/db.php';
require_once '../models/Mascota.php';

// 2. Obtenemos el ID y buscamos los datos actuales
$id = $_GET['id'];
$modelo = new Mascota($conexion);
$m = $modelo->obtenerPorId($id);

// Si por alguna razón no existe el registro, volvemos a la lista
if (!$m) {
    header("Location: ver_lista.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Turno | Peluquería Canina</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #eef2f7; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        h2 { color: #2d3436; text-align: center; margin-bottom: 30px; font-weight: 600; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 2; }
        label { display: block; margin-bottom: 5px; color: #636e72; font-size: 13px; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 2px solid #f1f3f5; border-radius: 10px; box-sizing: border-box; transition: 0.3s; outline: none; }
        input:focus { border-color: #0984e3; background: #f8fbff; }
        .btn-group { margin-top: 25px; display: flex; gap: 10px; }
        .btn { flex: 1; padding: 15px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; transition: 0.3s; text-align: center; text-decoration: none; font-size: 14px; }
        .btn-update { background: #0984e3; color: white; }
        .btn-update:hover { background: #0773c5; transform: translateY(-2px); }
        .btn-cancel { background: #dfe6e9; color: #636e72; }
        .btn-cancel:hover { background: #b2bec3; }
    </style>
</head>
<body>

<div class="card">
    <h2>✏️ Editar Turno</h2>
    <form action="../controllers/MascotaController.php" method="POST">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
        
        <div class="grid-form">
            <div class="full-width">
                <label>Nombre del Perrito</label>
                <input type="text" name="nombre" value="<?php echo $m['nombre_perro']; ?>" required>
            </div>
            
            <div>
                <label>Raza</label>
                <input type="text" name="raza" value="<?php echo $m['raza']; ?>" required>
            </div>

            <div>
                <label>Teléfono Dueño</label>
                <input type="tel" name="telefono" value="<?php echo $m['telefono']; ?>" required>
            </div>

            <div class="full-width">
                <label>Nombre del Dueño</label>
                <input type="text" name="dueño" value="<?php echo $m['dueño']; ?>" required>
            </div>

            <div>
                <label>Fecha del Turno</label>
                <input type="date" name="fecha_turno" value="<?php echo $m['fecha_turno']; ?>" required>
            </div>

            <div>
                <label>Hora del Turno</label>
                <input type="time" name="hora_turno" value="<?php echo $m['hora_turno']; ?>" required>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-update">Guardar Cambios</button>
            <a href="ver_lista.php" class="btn btn-cancel">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>