<?php
class Doctor {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT doctors.*, departments.name as dept_name 
                         FROM doctors 
                         LEFT JOIN departments ON doctors.department_id = departments.id 
                         ORDER BY doctors.created_at DESC");
        return $this->db->resultSet();
    }

    public function add($data) {
        $this->db->query("INSERT INTO doctors (name, specialization, department_id, phone, email) 
                         VALUES (:name, :specialization, :department_id, :phone, :email)");
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':specialization', $data['specialization']);
        $this->db->bind(':department_id', $data['department_id']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':email', $data['email']);
        return $this->db->execute();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM doctors WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function update($data) {
        $this->db->query("UPDATE doctors SET name = :name, specialization = :specialization, 
                         department_id = :department_id, phone = :phone, email = :email 
                         WHERE id = :id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':specialization', $data['specialization']);
        $this->db->bind(':department_id', $data['department_id']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':email', $data['email']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM doctors WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>
