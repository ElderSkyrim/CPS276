<?php

require_once
__DIR__ .
'/../classes/Pdo_methods.php';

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

$pdo =
new PdoMethods();

$sql =
"DELETE FROM contacts
WHERE id=:id";

$bindings = [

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
        'message'=>'Delete Failed'

    ]);

    exit();
}

echo json_encode([

    'error'=>false,
    'message'=>'Contact Deleted'

]);