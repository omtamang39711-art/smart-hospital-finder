<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../models/Hospital.php';
require_once __DIR__ . '/../models/Appointment.php';

requireAdmin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$h = new Hospital();
$a = new Appointment();

switch ($action) {
  case 'hospital_create':
    $h->create([
      'name' => $_POST['name'] ?? '',
      'license_no' => $_POST['license_no'] ?? '',
      'address' => $_POST['address'] ?? '',
      'city' => $_POST['city'] ?? '',
      'state' => $_POST['state'] ?? '',
      'postcode' => $_POST['postcode'] ?? '',
      'lat' => $_POST['lat'] ?? null,
      'lng' => $_POST['lng'] ?? null,
      'phone' => $_POST['phone'] ?? '',
      'email' => $_POST['email'] ?? '',
      'capacity_total' => (int)($_POST['capacity_total'] ?? 100),
      'capacity_emergency' => (int)($_POST['capacity_emergency'] ?? 20),
      'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ]);
    header('Location: ../public/?page=admin'); exit;

  case 'hospital_update':
    $h->update((int)$_POST['id'], [
      'name' => $_POST['name'] ?? '',
      'license_no' => $_POST['license_no'] ?? '',
      'address' => $_POST['address'] ?? '',
      'city' => $_POST['city'] ?? '',
      'state' => $_POST['state'] ?? '',
      'postcode' => $_POST['postcode'] ?? '',
      'lat' => $_POST['lat'] ?? null,
      'lng' => $_POST['lng'] ?? null,
      'phone' => $_POST['phone'] ?? '',
      'email' => $_POST['email'] ?? '',
      'capacity_total' => (int)($_POST['capacity_total'] ?? 100),
      'capacity_emergency' => (int)($_POST['capacity_emergency'] ?? 20),
      'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ]);
    header('Location: ../public/?page=admin'); exit;

  case 'hospital_delete':
    $h->delete((int)$_POST['id']);
    header('Location: ../public/?page=admin'); exit;

  case 'wait_time':
    $h->updateWaitTime((int)$_POST['hospital_id'], (int)$_POST['minutes']);
    header('Location: ../public/?page=admin'); exit;

  case 'apt_status':
    $a->setStatus((int)$_POST['id'], $_POST['status'] ?? 'pending');
    header('Location: ../public/?page=admin'); exit;
}

header('Location: ../public/?page=admin');