<?php

include '../connection.php';

header("Content-Type: application/json");

$result = $mysqli->query("SELECT p.*,(SELECT COUNT(*) FROM Comments c WHERE c.post_id = p.id) AS comment_count
FROM Posts p order by id desc;");

$posts = fetchRows($result);

echo json_encode([
    "status" => "success",
    "message" => "Got posts results successfully",
    "data" => $posts
]);