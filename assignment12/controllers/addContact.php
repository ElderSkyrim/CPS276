<?php

require_once __DIR__ . '/../classes/Pdo_methods.php';
require_once __DIR__ . '/../classes/Validation.php';

header('Content-Type: application/json');

$data = json_decode(
    file_get_contents("php://input"),
    true
);

if (!$data) {

    echo json_encode([
        'error' => true,
        'message' => 'No data received.'
    ]);

    exit();
}

$fname = trim($data['fname'] ?? '');
$lname = trim($data['lname'] ?? '');
$address = trim($data['address'] ?? '');
$city = trim($data['city'] ?? '');
$state = trim($data['state'] ?? '');
$zip = trim($data['zip'] ?? '');
$phone = trim($data['phone'] ?? '');

$errors = [];

$v = new Validation();

if ($fname === '' || !$v->checkFormat($fname, 'name')) {
    $errors['fname'] = 'Invalid First Name';
}

if ($lname === '' || !$v->checkFormat($lname, 'name')) {
    $errors['lname'] = 'Invalid Last Name';
}

if ($address === '' || !$v->checkFormat($address, 'address')) {
    $errors['address'] = 'Invalid Address';
}

if ($city === '' || !$v->checkFormat($city, 'city')) {
    $errors['city'] = 'Invalid City';
}

if ($state === '') {
    $errors['state'] = 'State Required';
}

if ($zip === '' || !$v->checkFormat($zip, 'zip')) {
    $errors['zip'] = 'Invalid Zip';
}

if ($phone === '' || !$v->checkFormat($phone, 'phone')) {
    $errors['phone'] = 'Invalid Phone';
}

if (count($errors) > 0) {

    echo json_encode([
        'error' => true,
        'message' => 'Please correct the form errors.',
        'errors' => $errors
    ]);

    exit();
}

$pdo = new PdoMethods();

$sql = "INSERT INTO contacts
(
    fname,
    lname,
    address,
    city,
    state,
    zip,
    phone
)
VALUES
(
    :fname,
    :lname,
    :address,
    :city,
    :state,
    :zip,
    :phone
)";

$bindings = [

    [':fname', $fname, 'str'],
    [':lname', $lname, 'str'],
    [':address', $address, 'str'],
    [':city', $city, 'str'],
    [':state', $state, 'str'],
    [':zip', $zip, 'str'],
    [':phone', $phone, 'str']

];

$result = $pdo->otherBinded(
    $sql,
    $bindings
);

if ($result === 'error') {

    echo json_encode([
        'error' => true,
        'message' => 'Database Error'
    ]);

    exit();
}

echo json_encode([
    'error' => false,
    'message' => 'Contact Information Added'
]);