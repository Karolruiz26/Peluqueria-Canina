<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Peluquería Canina | Agendar Turno</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #eef2f7; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        h2 { color: #2d3436; text-align: center; margin-bottom: 30px; font-weight: 600; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 2; }
        label { display: block; margin-bottom: 5px; color: #636e72; font-size: 13px; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 2px solid #f1f3f5; border-radius: 10px; box-sizing: border-box; transition: 0.3s; outline: none; }
        input:focus { border-color: #74b9ff; background: #f8fbff; }
        .btn-group { margin-top: 25px; display: flex; gap: 10px; }
        .btn { flex: 1; padding: 15px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; transition: 0.3s; text-align: center; text-decoration: none; }
        .btn-save { background: #00b894; color: white; }
        .btn-save:hover { background: #00a087; transform: translateY(-2px); }
        .btn-view { background: #0984e3; color: white; }
    </style>
</head>
<body>

<div class="card">
    <h2>🐾 Agendar Turno</h2>
    <form action="../controllers/MascotaController.php" method="POST">
        <input type="hidden" name="accion" value="guardar">
        
        <div class="grid-form">
            <div class="full-width">
                <label>Nombre del Perrito</label>
                <input type="text" name="nombre" placeholder="Ej: Koda" required>
            </div>
            
            <div>
                <label>Raza</label>
                <input type="text" name="raza" placeholder="Ej: Shih Tzu" required>
            </div>

            <div>
                <label>Teléfono Dueño</label>
                <input type="tel" name="telefono" placeholder="300..." required>
            </div>

            <div class="full-width">
                <label>Nombre del Dueño</label>
                <input type="text" name="dueño" placeholder="Nombre completo" required>
            </div>

            <div>
                <label>Fecha del Turno</label>
                <input type="date" name="fecha_turno" required>
            </div>

            <div>
                <label>Hora del Turno</label>
                <input type="time" name="hora_turno" required>
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-save">Agendar Turno</button>
            <a href="ver_lista.php" class="btn btn-view">Ver Agenda</a>
        </div>
    </form>
</div>

</body>
</html>