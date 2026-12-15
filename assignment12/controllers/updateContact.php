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
'php://input'
),
true
);

$id =
$data['id'] ?? 0;

$fname =
trim($data['fname'] ?? '');

$lname =
trim($data['lname'] ?? '');

$address =
trim($data['address'] ?? '');

$city =
trim($data['city'] ?? '');

$state =
trim($data['state'] ?? '');

$zip =
trim($data['zip'] ?? '');

$phone =
trim($data['phone'] ?? '');

$v =
new Validation();

$errors = [];

if(
$fname === '' ||
!$v->checkFormat($fname,'name')
){
    $errors['fname'] =
    'Invalid First Name';
}

if(
$lname === '' ||
!$v->checkFormat($lname,'name')
){
    $errors['lname'] =
    'Invalid Last Name';
}

if(
$address === '' ||
!$v->checkFormat($address,'address')
){
    $errors['address'] =
    'Invalid Address';
}

if(
$city === '' ||
!$v->checkFormat($city,'city')
){
    $errors['city'] =
    'Invalid City';
}

if(
$phone === '' ||
!$v->checkFormat($phone,'phone')
){
    $errors['phone'] =
    'Invalid Phone';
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
"UPDATE contacts
SET

fname=:fname,
lname=:lname,
address=:address,
city=:city,
state=:state,
zip=:zip,
phone=:phone

WHERE id=:id";

$bindings = [

    [':fname',$fname,'str'],
    [':lname',$lname,'str'],
    [':address',$address,'str'],
    [':city',$city,'str'],
    [':state',$state,'str'],
    [':zip',$zip,'str'],
    [':phone',$phone,'str'],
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
    'message'=>'Contact Updated'

]);