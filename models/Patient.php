<?php
class Patient {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM patients ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function search($query) {
        $this->db->query("SELECT * FROM patients WHERE name LIKE :query OR phone LIKE :query");
        $this->db->bind(':query', '%' . $query . '%');
        return $this->db->resultSet();
    }

    public function add($data) {
        $this->db->query("INSERT INTO patients (name, gender, dob, phone, address) 
                         VALUES (:name, :gender, :dob, :phone, :address)");
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM patients WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function update($data) {
        $this->db->query("UPDATE patients SET name = :name, gender = :gender, 
                         dob = :dob, phone = :phone, address = :address 
                         WHERE id = :id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM patients WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>
