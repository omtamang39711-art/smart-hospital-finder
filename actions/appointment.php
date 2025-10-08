<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../models/Appointment.php';

if (!isLoggedIn()) { header('Location: ../public/?page=login'); exit; }

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$apt = new Appointment();

if ($action === 'book') {
  $hospitalId = (int)($_POST['hospital_id'] ?? 0);
  $serviceId  = (int)($_POST['service_id'] ?? 0);
  $startAt    = trim($_POST['start_at'] ?? '');
  $endAt      = trim($_POST['end_at'] ?? '');
  $notes      = trim($_POST['notes'] ?? '');

  if ($hospitalId <= 0 || $serviceId <= 0 || $startAt === '' || $endAt === '') {
    header('Location: ../public/?page=search'); exit;
  }
  try {
    $apt->create($_SESSION['user_id'], $hospitalId, $serviceId, $startAt, $endAt, $notes);
    header('Location: ../public/?page=dashboard'); exit;
  } catch (Exception $e) {
    header('Location: ../public/?page=search'); exit;
  }
}

if ($action === 'cancel') {
  $id = (int)($_POST['appointment_id'] ?? 0);
  if ($id > 0) { $apt->cancel($id, $_SESSION['user_id']); }
  header('Location: ../public/?page=dashboard'); exit;
}

header('Location: ../public/?page=home');