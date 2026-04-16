<?php
class Mascota {
    private $db;

    public function __construct($con) {
        $this->db = $con;
    }

    public function registrar($n, $r, $d, $tel, $fecha, $hora) {
        $sql = "INSERT INTO mascotas (nombre_perro, raza, dueño, telefono, fecha_turno, hora_turno) 
                VALUES ('$n', '$r', '$d', '$tel', '$fecha', '$hora')";
        return mysqli_query($this->db, $sql);
    }

    public function listarTodos() {
        // Ordenamos por fecha y hora para que veas primero los turnos más cercanos
        $sql = "SELECT * FROM mascotas ORDER BY fecha_turno ASC, hora_turno ASC";
        return mysqli_query($this->db, $sql);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM mascotas WHERE id = $id";
        $res = mysqli_query($this->db, $sql);
        return mysqli_fetch_assoc($res);
    }

    public function actualizar($id, $n, $r, $d, $tel, $fecha, $hora) {
        $sql = "UPDATE mascotas SET 
                nombre_perro='$n', 
                raza='$r', 
                dueño='$d', 
                telefono='$tel', 
                fecha_turno='$fecha', 
                hora_turno='$hora' 
                WHERE id=$id";
        return mysqli_query($this->db, $sql);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM mascotas WHERE id = $id";
        return mysqli_query($this->db, $sql);
    }
}
?>