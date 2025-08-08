<?php

include '../connection.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// post_id

if (!isset($data["id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Post id is required"
    ]);
    exit;
}
$userId = $data["id"];

$result = $mysqli->query("SELECT * FROM posts WHERE user_id=$userId ORDER BY id DESC LIMIT 10 ");
$posts = fetchRows($result);


echo json_encode([
    "status" => "success",
    "message" => "we got your post successfully",
    "data" => $posts
]);
