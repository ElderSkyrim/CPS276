<?php

session_start();

require_once __DIR__ . '/../classes/Pdo_methods.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'error' => true,
        'message' => 'Use POST'
    ]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if ($email === '' || $password === '') {
    echo json_encode([
        'error' => true,
        'message' => 'Email and Password are required'
    ]);
    exit();
}

$pdo = new PdoMethods();

$sql = "SELECT * FROM admins WHERE email = :email";

$bindings = [
    [':email', $email, 'str']
];

$result = $pdo->selectBinded($sql, $bindings);

if ($result === 'error' || count($result) === 0) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password'
    ]);
    exit();
}

$user = $result[0];

if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'error' => true,
        'message' => 'Invalid email or password'
    ]);
    exit();
}

$_SESSION['userid'] = $user['id'];
$_SESSION['fname'] = $user['fname'];
$_SESSION['lname'] = $user['lname'];
$_SESSION['status'] = $user['status'];

echo json_encode([
    'error' => false,
    'message' => 'Login Successful',
    'status' => $user['status']
]);