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
$postId = $data["id"];

$result = $mysqli->query("SELECT * FROM posts WHERE id=$postId");
$posts = fetchRows($result);


echo json_encode([
    "status" => "success",
    "message" => "we got your post successfully",
    "data" => $posts
]);
$result1 = $mysqli->query("SELECT * FROM comments WHERE post_id=$postId ORDER BY id DESC LIMIT 15");
$comments = fetchRows($result1);


echo json_encode(value: [
    "message" => "With these below comments",
    "data" => $comments
]);