<?php
if (!file_exists(__DIR__ . "/.env")) {
    http_response_code(500);
    die("File .env belum ada.");
}

// baca isi .env per baris
$env = [];
$lines = file(__DIR__ . "/.env", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    if (strpos($line, "=") !== false) {
        [$name, $value] = explode("=", $line, 2);
        $env[trim($name)] = trim($value);
    }
}

$conn = new mysqli($env["DB_HOST"], $env["DB_USER"], $env["DB_PASSWORD"], $env["DB_NAME"]);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
