<?php

header('Content-Type: application/json');

$file = file_get_contents("books.json");
$data = json_decode($file, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);

    echo json_encode([
        "error" => "Invalid JSON"
    ]);

    exit;
}

$books = $data['books'];

if (isset($_GET['genre'])) {
    $genre = $_GET['genre'];

    $books = array_filter($books, function($b) use ($genre) {
        return in_array($genre, $b['genres']);
    });
}

if (isset($_GET['available'])) {
    $available = $_GET['available'];

    $books = array_filter($books, function($b) use ($available) {

        if ($available === "true") {
            return $b['available'] === true;
        }

        if ($available === "false") {
            return $b['available'] === false;
        }

        return true;
    });
}

$books = array_values($books);

$result = [
    "count" => count($books),
    "books" => $books
];

echo json_encode($result, JSON_PRETTY_PRINT);

?>