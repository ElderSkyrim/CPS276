<?php
//WRITE YOUR CODE HERE
require_once("../classes/Pdo_methods.php");

$pdo = new PdoMethods();

$sql = "SELECT name FROM names ORDER BY name";

$records = $pdo->selectNotBinded($sql);

if($records == "error") {
    echo json_encode([
        "masterstatus" => "error",
        "msg" => "Error retrieving names."
    ]);
    exit();
}

$output = "";

foreach($records as $row) {
    $output .= htmlspecialchars($row['name']) . "<br>";
}

echo json_encode([
    "masterstatus" => "success",
    "names" => $output
]);

?>