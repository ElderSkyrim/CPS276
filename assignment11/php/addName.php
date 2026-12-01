<?php
//WRITE YOUR CODE HERE
require_once("../classes/Pdo_methods.php");

$data = json_decode(file_get_contents("php://input"));

$name = trim($data->name);

$nameParts = explode(" ", $name);

if(count($nameParts) >= 2) {
    $firstName = $nameParts[0];
    $lastName = $nameParts[1];
    $formattedName = $lastName . ", " . $firstName;
}
else {
    $formattedName = $name;
}

$pdo = new PdoMethods();

$sql = "INSERT INTO names (name) VALUES (:name)";

$bindings = [
    [':name', $formattedName, 'str']
];

$result = $pdo->otherBinded($sql, $bindings);

if($result == "noerror") {
    echo json_encode([
        "masterstatus" => "success",
        "msg" => "Name added successfully."
    ]);
}
else {
    echo json_encode([
        "masterstatus" => "error",
        "msg" => "Unable to add name."
    ]);
}

?>