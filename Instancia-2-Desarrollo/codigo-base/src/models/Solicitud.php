<?php
require_once __DIR__ . '/Database.php';

class Solicitud {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($filters = []) {
        $sql = 'SELECT * FROM solicitudes';
        $where = [];
        $params = [];

        if (!empty($filters['estado'])) {
            $where[] = 'estado = ?';
            $params[] = $filters['estado'];
        }

        if (!empty($filters['prioridad'])) {
            $where[] = 'prioridad = ?';
            $params[] = $filters['prioridad'];
        }

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= " ORDER BY FIELD(prioridad, 'alta', 'media', 'baja') ASC, created_at ASC";
        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query('SELECT * FROM solicitudes WHERE id = ?', [$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = 'INSERT INTO solicitudes (titulo, descripcion, area_solicitante, area_destino, prioridad, estado)
                VALUES (?, ?, ?, ?, ?, ?)';
        $params = [
            $data['titulo'],
            $data['descripcion'],
            $data['area_solicitante'],
            $data['area_destino'],
            $data['prioridad'] ?? 'media',
            'pendiente'
        ];
        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $sql = 'UPDATE solicitudes SET titulo = ?, descripcion = ?, area_solicitante = ?,
                area_destino = ?, prioridad = ? WHERE id = ?';
        $params = [
            $data['titulo'],
            $data['descripcion'],
            $data['area_solicitante'],
            $data['area_destino'],
            $data['prioridad'],
            $id
        ];
        $this->db->query($sql, $params);
        return true;
    }

    public function delete($id) {
        $stmt = $this->db->query('DELETE FROM solicitudes WHERE id = ?', [$id]);
        return $stmt->rowCount() > 0;
    }

    public function cambiarEstado($id, $nuevoEstado) {
        $this->db->query(
            'UPDATE solicitudes SET estado = ? WHERE id = ?',
            [$nuevoEstado, $id]
        );
        return true;
    }

    public function validate($data) {
        $errors = [];
        if (empty($data['titulo'])) {
            $errors[] = 'El título es obligatorio';
        }
        if (empty($data['descripcion'])) {
            $errors[] = 'La descripción es obligatoria';
        }
        if (empty($data['area_solicitante'])) {
            $errors[] = 'El área solicitante es obligatoria';
        }
        if (empty($data['area_destino'])) {
            $errors[] = 'El área destinataria es obligatoria';
        }
        if (empty($data['prioridad'])) {
            $errors[] = 'La prioridad es obligatoria';
        }
        return $errors;
    }
}
?>
