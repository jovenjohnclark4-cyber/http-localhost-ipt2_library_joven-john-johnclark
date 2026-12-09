<?php

mysqli_report(MYSQLI_REPORT_OFF);

header('Content-Type: application/json');

$conn = new mysqli(
    'localhost',
    'root',
    '',
    'ipt2'
);

if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "error" => "Database connection failed"
    ]);

    exit;
}

$result = $conn->query("SELECT * FROM books");

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "error" => "Database query failed"
    ]);

    exit;
}

$rows = $result->fetch_all(MYSQLI_ASSOC);

$books = [];

foreach ($rows as $row) {

    $books[] = [
        "isbn" => $row['isbn'],
        "title" => $row['title'],
        "author" => $row['author'],
        "year" => (int)$row['year'],
        "copies" => (int)$row['copies'],
        "available" => (bool)$row['available'],
        "subtitle" => $row['subtitle'],
        "genres" => array_map(
            'trim',
            explode(',', $row['genres'])
        ),
        "shelf" => [
            "floor" => (int)$row['shelf_floor'],
            "section" => $row['shelf_section']
        ]
    ];
}

$response = [
    "count" => count($books),
    "books" => $books
];

echo json_encode($response, JSON_PRETTY_PRINT);

$conn->close();

?>