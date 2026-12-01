<?php

//WRITE YOUR CODE HERE
require_once("../classes/Pdo_methods.php");

$pdo = new PdoMethods();

$sql = "DELETE FROM names";

$result = $pdo->otherNotBinded($sql);

if($result == "noerror") {
    echo json_encode([
        "masterstatus" => "success",
        "msg" => "All names deleted."
    ]);
}
else {
    echo json_encode([
        "masterstatus" => "error",
        "msg" => "Unable to delete names."
    ]);
}

?>