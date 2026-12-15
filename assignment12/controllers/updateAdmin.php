<?php

require_once
__DIR__ .
'/../classes/Pdo_methods.php';

require_once
__DIR__ .
'/../classes/Validation.php';

header(
'Content-Type: application/json'
);

$data =
json_decode(
    file_get_contents(
        "php://input"
    ),
    true
);

$id =
$data['id'] ?? 0;

$fname =
trim($data['fname'] ?? '');

$lname =
trim($data['lname'] ?? '');

$email =
trim($data['email'] ?? '');

$status =
trim($data['status'] ?? '');

$errors = [];

$v =
new Validation();

if(
    $fname == '' ||
    !$v->checkFormat(
        $fname,
        'name'
    )
){
    $errors['fname'] =
    'Invalid First Name';
}

if(
    $lname == '' ||
    !$v->checkFormat(
        $lname,
        'name'
    )
){
    $errors['lname'] =
    'Invalid Last Name';
}

if(
    $email == '' ||
    !$v->checkFormat(
        $email,
        'email'
    )
){
    $errors['email'] =
    'Invalid Email';
}

if(
    $status != 'admin' &&
    $status != 'staff'
){
    $errors['status'] =
    'Invalid Status';
}

if(count($errors)>0){

    echo json_encode([

        'error'=>true,
        'message'=>'Validation Failed',
        'errors'=>$errors

    ]);

    exit();
}

$pdo =
new PdoMethods();

$sql =
"UPDATE admins
SET

fname=:fname,
lname=:lname,
email=:email,
status=:status

WHERE id=:id";

$bindings = [

    [':fname',$fname,'str'],
    [':lname',$lname,'str'],
    [':email',$email,'str'],
    [':status',$status,'str'],
    [':id',$id,'int']

];

$result =
$pdo->otherBinded(
    $sql,
    $bindings
);

if($result === 'error'){

    echo json_encode([

        'error'=>true,
        'message'=>'Update Failed'

    ]);

    exit();
}

echo json_encode([

    'error'=>false,
    'message'=>'Admin Updated'

]);