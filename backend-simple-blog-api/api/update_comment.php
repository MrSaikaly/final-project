<?php

include '../connection.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// user_id, option

if (!isset($data["id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "id is required"
    ]);
    exit;
}

if (!isset($data["content"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Content is required"
    ]);
    exit;
}

$id = $data["id"];
$content = $data["content"];

$statement = $mysqli->prepare("UPDATE comments SET `content`=? WHERE id=?");
    $statement->bind_param("si", $content, $id);
    $statement->execute();

echo json_encode([
    "status" => "success",
    "message" => "Comment Updated successfully"
]);
