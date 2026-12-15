<?php

require_once
__DIR__ .
'/../classes/Pdo_methods.php';

header(
'Content-Type: application/json'
);

$pdo =
new PdoMethods();

$sql =
"SELECT * FROM contacts
ORDER BY lname,fname";

$result =
$pdo->selectNotBinded($sql);

if($result === 'error'){

    echo json_encode([

        'error'=>true,
        'message'=>'Database Error'

    ]);

    exit();
}

echo json_encode([

    'error'=>false,

    'contacts'=>$result

]);