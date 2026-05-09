<?php
class Appointment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT appointments.*, patients.name as patient_name, doctors.name as doctor_name 
                         FROM appointments 
                         JOIN patients ON appointments.patient_id = patients.id 
                         JOIN doctors ON appointments.doctor_id = doctors.id 
                         ORDER BY appointments.appointment_date DESC");
        return $this->db->resultSet();
    }

    public function add($data) {
        $this->db->query("INSERT INTO appointments (patient_id, doctor_id, appointment_date, status, notes) 
                         VALUES (:patient_id, :doctor_id, :appointment_date, :status, :notes)");
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':doctor_id', $data['doctor_id']);
        $this->db->bind(':appointment_date', $data['appointment_date']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':notes', $data['notes']);
        return $this->db->execute();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM appointments WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function update($data) {
        $this->db->query("UPDATE appointments SET patient_id = :patient_id, doctor_id = :doctor_id, 
                         appointment_date = :appointment_date, status = :status, notes = :notes 
                         WHERE id = :id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':doctor_id', $data['doctor_id']);
        $this->db->bind(':appointment_date', $data['appointment_date']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':notes', $data['notes']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM appointments WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getStats() {
        $stats = [];
        $this->db->query("SELECT COUNT(*) as total FROM patients");
        $stats['patients'] = $this->db->single()->total;
        
        $this->db->query("SELECT COUNT(*) as total FROM doctors");
        $stats['doctors'] = $this->db->single()->total;
        
        $this->db->query("SELECT COUNT(*) as total FROM appointments");
        $stats['appointments'] = $this->db->single()->total;
        
        return $stats;
    }
}
?>
