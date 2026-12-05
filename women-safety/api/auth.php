<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
$data   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $data['action'] ?? $_GET['action'] ?? '';
if ($action === 'register') {
    echo json_encode(Auth::register($data));
} elseif ($action === 'login') {
    echo json_encode(Auth::login($data['email'] ?? '', $data['password'] ?? ''));
} elseif ($action === 'logout') {
    Auth::logout();
}
