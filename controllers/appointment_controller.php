<?php
// File: smart-hospital/controllers/appointment_controller.php

session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../models/Appointment.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$appointment = new Appointment();

switch ($action) {
    case 'cancel':
        handleCancel();
        break;
    case 'book':
        handleBook();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit;
}

function handleCancel() {
    global $appointment;
    
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login first']);
        exit;
    }
    
    $appointmentId = $_POST['appointment_id'] ?? '';
    
    if (empty($appointmentId)) {
        echo json_encode(['success' => false, 'message' => 'Invalid appointment ID']);
        exit;
    }
    
    if ($appointment->cancel($appointmentId, $_SESSION['user_id'])) {
        echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to cancel appointment']);
    }
    exit;
}

function handleBook() {
    // Booking functionality would be implemented here
    // For now, redirect to search page
    header('Location: ../public/?page=search');
    exit;
}

