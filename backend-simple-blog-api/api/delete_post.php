<?php
include '../connection.php';
header("Content-Type: application/json");

$data= json_decode(file_get_contents("php://input"),true);

if (!isset($data["id"])) 
    {
        http_response_code(500);
        echo json_encode([
            "result"=>"failed",
            "message"=>"Id is required"]);
        exit();
    }
    
$id=$data["id"];
$mysqli->query("DELETE FROM posts WHERE id=$id");
echo json_encode([
    "result"=> "success",
    "message"=> "Post Deleted Successfully"
]);