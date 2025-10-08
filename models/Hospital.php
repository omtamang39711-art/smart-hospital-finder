<?php
class Hospital {
  private $db;
  public function __construct(){ $this->db = getDB(); }

  // Used by dashboards/admin listings
  public function getAll(){
    return $this->db->fetchAll("
      SELECT h.*, wt.minutes AS wait_time
      FROM hospitals h
      LEFT JOIN wait_times wt ON wt.hospital_id = h.id
      WHERE h.is_active = 1
      ORDER BY h.name
    ");
  }

  // ---- NEW: search() used by Find Hospitals page ----
  // $location: free text (address/city/state/postcode)
  // $service:  service id OR service name; '' / 'All' = no filter
  // $distance: number (km). Only applied when $lat/$lng provided.
  // $lat,$lng: optional user coordinates (to compute true distance)
  public function search($location = '', $service = '', $distance = '', $lat = null, $lng = null){
    $params = [];

    // Distance column (Haversine) only when lat/lng provided
    if ($lat !== null && $lng !== null && $lat !== '' && $lng !== '') {
      $distanceSelect = ",
        (6371 * ACOS(
          COS(RADIANS(?)) * COS(RADIANS(COALESCE(h.lat,0))) *
          COS(RADIANS(COALESCE(h.lng,0)) - RADIANS(?)) +
          SIN(RADIANS(?)) * SIN(RADIANS(COALESCE(h.lat,0)))
        )) AS distance";
      array_push($params, (float)$lat, (float)$lng, (float)$lat);
    } else {
      $distanceSelect = ", 0 AS distance";
    }

    $sql = "SELECT h.*, wt.minutes AS wait_time $distanceSelect
            FROM hospitals h
            LEFT JOIN wait_times wt ON wt.hospital_id = h.id";

    // Join service tables only if filtering by service
    if ($service !== '' && strtolower($service) !== 'all') {
      $sql .= " JOIN hospital_services hs ON hs.hospital_id = h.id
                JOIN services s ON s.id = hs.service_id";
    }

    $sql .= " WHERE h.is_active = 1";

    if ($location !== '') {
      $sql .= " AND (h.address LIKE ? OR h.city LIKE ? OR h.state LIKE ? OR h.postcode LIKE ?)";
      $like = '%'.$location.'%';
      array_push($params, $like, $like, $like, $like);
    }

    if ($service !== '' && strtolower($service) !== 'all') {
      if (is_numeric($service)) {
        $sql .= " AND hs.service_id = ?";
        $params[] = (int)$service;
      } else {
        $sql .= " AND s.name LIKE ?";
        $params[] = '%'.$service.'%';
      }
    }

    if ($lat !== null && $lng !== null && $distance !== '' && is_numeric($distance)) {
      $sql .= " HAVING distance <= ?";
      $params[] = (float)$distance;
      $sql .= " ORDER BY distance ASC";
    } else {
      $sql .= " ORDER BY h.name ASC";
    }

    return $this->db->fetchAll($sql, $params);
  }

  public function getById($id){ return $this->db->fetch("SELECT * FROM hospitals WHERE id=?", [(int)$id]); }

  public function create($d){
    $sql = "INSERT INTO hospitals (name, license_no, address, city, state, postcode, lat, lng, phone, email,
             capacity_total, capacity_emergency, is_active, created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?, NOW())";
    $this->db->query($sql, [
      $d['name'],$d['license_no'],$d['address'],$d['city'],$d['state'],$d['postcode'],
      $d['lat'],$d['lng'],$d['phone'],$d['email'],$d['capacity_total'],$d['capacity_emergency'],$d['is_active']
    ]);
    return $this->db->lastInsertId();
  }

  public function update($id,$d){
    $sql = "UPDATE hospitals SET
              name=?, license_no=?, address=?, city=?, state=?, postcode=?, lat=?, lng=?, phone=?, email=?,
              capacity_total=?, capacity_emergency=?, is_active=?
            WHERE id=?";
    return $this->db->query($sql, [
      $d['name'],$d['license_no'],$d['address'],$d['city'],$d['state'],$d['postcode'],
      $d['lat'],$d['lng'],$d['phone'],$d['email'],$d['capacity_total'],$d['capacity_emergency'],$d['is_active'],
      (int)$id
    ]);
  }

  public function delete($id){ return $this->db->query("DELETE FROM hospitals WHERE id=?", [(int)$id]); }

  public function updateWaitTime($hospitalId,$minutes){
    $sql = "INSERT INTO wait_times (hospital_id, minutes, updated_at)
            VALUES (?, ?, NOW())
            ON DUPLICATE KEY UPDATE minutes=VALUES(minutes), updated_at=NOW()";
    return $this->db->query($sql, [(int)$hospitalId, (int)$minutes]);
  }
}
