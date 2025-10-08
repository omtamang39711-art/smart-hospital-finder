<?php
// File: smart-hospital/controllers/auth_controller.php

session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../models/User.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$user = new User();

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'register':
        handleRegister();
        break;
    case 'logout':
        handleLogout();
        break;
    default:
        header('Location: ../public/?page=home');
        exit;
}

function handleLogin() {
    global $user;
    
    $identifier = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($identifier) || empty($password)) {
        setFlashMessage('Please fill in all fields', 'danger');
        header('Location: ../public/?page=login');
        exit;
    }
    
    $userData = $user->getByEmailOrPhone($identifier);
    
    if (!$userData || !$user->verifyPassword($password, $userData['password_hash'])) {
        setFlashMessage('Invalid credentials', 'danger');
        header('Location: ../public/?page=login');
        exit;
    }
    
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['user_role'] = $userData['role'];
    $_SESSION['user_name'] = $userData['name'];
    
    setFlashMessage('Login successful!', 'success');
    
    if ($userData['role'] === 'admin') {
        header('Location: ../public/?page=admin');
    } else {
        header('Location: ../public/?page=dashboard');
    }
    exit;
}

function handleRegister() {
    global $user;
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        setFlashMessage('Please fill in all fields', 'danger');
        header('Location: ../public/?page=register');
        exit;
    }
    
    if ($password !== $confirmPassword) {
        setFlashMessage('Passwords do not match', 'danger');
        header('Location: ../public/?page=register');
        exit;
    }
    
    if (strlen($password) < 6) {
        setFlashMessage('Password must be at least 6 characters', 'danger');
        header('Location: ../public/?page=register');
        exit;
    }
    
    // Check if user already exists
    if ($user->getByEmail($email)) {
        setFlashMessage('Email already registered', 'danger');
        header('Location: ../public/?page=register');
        exit;
    }
    
    // Create user
    try {
        $userId = $user->create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password
        ]);
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_role'] = 'patient';
        $_SESSION['user_name'] = $name;
        
        setFlashMessage('Registration successful!', 'success');
        header('Location: ../public/?page=dashboard');
        exit;
        
    } catch (Exception $e) {
        setFlashMessage('Registration failed. Please try again.', 'danger');
        header('Location: ../public/?page=register');
        exit;
    }
}

function handleLogout() {
    session_destroy();
    setFlashMessage('Logged out successfully', 'success');
    header('Location: ../public/?page=home');
    exit;
}

