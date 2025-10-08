<?php
class Appointment {
  private $db;
  public function __construct(){ $this->db = getDB(); }

  public function create($patientId,$hospitalId,$serviceId,$startAt,$endAt,$notes=''){
    $exists = $this->db->fetch("
      SELECT id FROM appointments
      WHERE hospital_id=? AND status IN ('pending','confirmed')
        AND ((start_at < ? AND end_at > ?) OR (start_at >= ? AND start_at < ?))
      LIMIT 1
    ", [(int)$hospitalId,$endAt,$startAt,$startAt,$endAt]);
    if ($exists) throw new Exception('Time slot unavailable');

    $this->db->query("
      INSERT INTO appointments (patient_id, hospital_id, service_id, start_at, end_at, status, notes, created_at)
      VALUES (?,?,?,?,?,'pending',?, NOW())
    ", [(int)$patientId,(int)$hospitalId,(int)$serviceId,$startAt,$endAt,$notes]);
    return $this->db->lastInsertId();
  }

  public function cancel($id,$patientId){
    $this->db->query("UPDATE appointments SET status='cancelled' WHERE id=? AND patient_id=?", [(int)$id,(int)$patientId]);
    return true;
  }

  public function setStatus($id,$status){
    $allowed = ['pending','confirmed','completed','cancelled','rejected'];
    if (!in_array($status, $allowed)) $status = 'pending';
    $this->db->query("UPDATE appointments SET status=? WHERE id=?", [$status,(int)$id]);
    return true;
  }

  public function getByPatient($patientId){
    return $this->db->fetchAll("
      SELECT a.*, h.name AS hospital_name, h.address, s.name AS service_name
      FROM appointments a
      JOIN hospitals h ON h.id=a.hospital_id
      JOIN services s  ON s.id=a.service_id
      WHERE a.patient_id=?
      ORDER BY a.start_at DESC
    ", [(int)$patientId]);
  }

  public function getAdminList($status='pending'){
    return $this->db->fetchAll("
      SELECT a.*, u.name AS patient_name, h.name AS hospital_name, s.name AS service_name
      FROM appointments a
      JOIN users u ON u.id=a.patient_id
      JOIN hospitals h ON h.id=a.hospital_id
      JOIN services s ON s.id=a.service_id
      WHERE a.status = ?
      ORDER BY a.start_at ASC
    ", [$status]);
  }

  public function getTodayCount(){
    $r=$this->db->fetch("SELECT COUNT(*) c FROM appointments WHERE DATE(start_at)=CURDATE()");
    return (int)($r['c']??0);
  }
  public function getTotalPatients(){
    $r=$this->db->fetch("SELECT COUNT(*) c FROM users WHERE role='patient'");
    return (int)($r['c']??0);
  }
}