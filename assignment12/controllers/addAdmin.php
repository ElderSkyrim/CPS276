<?php

require_once __DIR__ . '/../classes/Pdo_methods.php';
require_once __DIR__ . '/../classes/Validation.php';

header('Content-Type: application/json');

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$fname = trim($data['fname'] ?? '');
$lname = trim($data['lname'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$status = trim($data['status'] ?? '');

$errors = [];

$v = new Validation();

if (
    $fname === '' ||
    !$v->checkFormat($fname, 'name')
) {
    $errors['fname'] = 'Invalid First Name';
}

if (
    $lname === '' ||
    !$v->checkFormat($lname, 'name')
) {
    $errors['lname'] = 'Invalid Last Name';
}

if (
    $email === '' ||
    !$v->checkFormat($email, 'email')
) {
    $errors['email'] = 'Invalid Email';
}

if (
    $password === '' ||
    !$v->checkFormat($password, 'password')
) {
    $errors['password'] =
    'Password must contain uppercase letter, number and symbol';
}

if (
    $status !== 'staff' &&
    $status !== 'admin'
) {
    $errors['status'] =
    'Select a status';
}

if (count($errors) > 0) {

    echo json_encode([

        'error' => true,

        'message' =>
        'Please correct the form errors.',

        'errors' => $errors

    ]);

    exit();
}

$pdo = new PdoMethods();

$sql =
"SELECT id
FROM admins
WHERE email = :email";

$bindings = [

    [':email', $email, 'str']

];

$check =
$pdo->selectBinded(
    $sql,
    $bindings
);

if (
    $check !== 'error' &&
    count($check) > 0
) {

    echo json_encode([

        'error' => true,

        'message' =>
        'Email already exists'

    ]);

    exit();
}

$hash =
password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql =
"INSERT INTO admins
(
    fname,
    lname,
    email,
    password,
    status
)
VALUES
(
    :fname,
    :lname,
    :email,
    :password,
    :status
)";

$bindings = [

    [':fname', $fname, 'str'],
    [':lname', $lname, 'str'],
    [':email', $email, 'str'],
    [':password', $hash, 'str'],
    [':status', $status, 'str']

];

$result =
$pdo->otherBinded(
    $sql,
    $bindings
);

if ($result === 'error') {

    echo json_encode([

        'error' => true,

        'message' =>
        'Add Failed'

    ]);

    exit();
}

echo json_encode([

    'error' => false,

    'message' =>
    'Admin Added'

]);