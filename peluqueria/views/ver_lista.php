<?php
require_once '../config/db.php';
require_once '../models/Mascota.php';
$modelo = new Mascota($conexion);
$listaMascotas = $modelo->listarTodos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Turnos | Peluquería Canina</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #eef2f7; padding: 40px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h2 { margin: 0; color: #2d3436; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8fbff; color: #0984e3; font-size: 13px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f3f5; color: #636e72; font-size: 14px; }
        
        .badge-turno { background: #dfe6e9; padding: 5px 10px; border-radius: 8px; font-weight: 600; color: #2d3436; }
        .btn { padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 13px; transition: 0.3s; }
        .btn-add { background: #00b894; color: white; }
        .btn-edit { color: #0984e3; margin-right: 10px; }
        .btn-del { color: #d63031; }
        tr:hover { background: #fcfdfe; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>📅 Agenda de Turnos</h2>
        <a href="index.php" class="btn btn-add">+ Nuevo Turno</a>
    </header>

    <table>
        <thead>
            <tr>
                <th>Mascota</th>
                <th>Dueño / Teléfono</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($f = mysqli_fetch_assoc($listaMascotas)): ?>
            <tr>
                <td><strong><?php echo $f['nombre_perro']; ?></strong><br><small><?php echo $f['raza']; ?></small></td>
                <td><?php echo $f['dueño']; ?><br><small><?php echo $f['telefono']; ?></small></td>
                <td><?php echo $f['fecha_turno']; ?></td>
                <td><span class="badge-turno"><?php echo $f['hora_turno']; ?></span></td>
                <td>
                    <a href="editar.php?id=<?php echo $f['id']; ?>" class="btn-edit">Editar</a>
                    <a href="../controllers/MascotaController.php?accion=eliminar&id=<?php echo $f['id']; ?>" 
                       class="btn-del" onclick="return confirm('¿Eliminar turno?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>