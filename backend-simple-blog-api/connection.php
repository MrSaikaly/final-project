
<?php

$mysqli = new mysqli("localhost", "root", "password", "simple_blog");

if ($mysqli->connect_error) 
{
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "failed",
        "message" => "Failed to connect to database"
    ]);
    exit;
}


function fetchRows ($sqlResults)
{
    $results =[];
    $row=$sqlResults->fetch_assoc();
    while($row)
    {
        $results[]=$row;
        $row=$sqlResults->fetch_assoc();       
    }

    return $results;
}
