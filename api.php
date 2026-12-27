<?php
header("Content-Type: application/json");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// kirim response lalu berhenti
function sendResponse($code, $data = null) {
    http_response_code($code);

    if ($data !== null) {
        echo json_encode($data);
    }

    exit;
}

function sendError($code, $message) {
    sendResponse($code, ["message" => $message]);
}

// cari tugas, kalau tidak ada langsung 404
function getTask($conn, $id) {
    $query = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();

    $task = $query->get_result()->fetch_assoc();

    if (!$task) {
        sendError(404, "Tugas tidak ditemukan.");
    }

    return $task;
}

function checkCategory($category) {
    if ($category !== "personal" && $category !== "shared") {
        sendError(400, "Category harus personal atau shared.");
    }
}

// ambil data dari form lalu cek isinya
function getInput() {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        sendError(400, "Format JSON tidak valid.");
    }

    $title = $input["title"] ?? "";
    $description = $input["description"] ?? "";
    $deadline = $input["deadline"] ?? "";
    $category = $input["category"] ?? "";

    if (!is_string($title) || !is_string($description) || !is_string($deadline)) {
        sendError(400, "Tipe data tidak valid.");
    }

    $title = trim($title);
    $description = trim($description);

    if ($title === "" || $description === "") {
        sendError(400, "Task Name dan Description wajib diisi.");
    }

    if (mb_strlen($title) > 255) {
        sendError(400, "Task Name maksimal 255 karakter.");
    }

    checkCategory($category);

    // deadline boleh kosong
    if ($deadline !== "") {
        $date = DateTime::createFromFormat("Y-m-d", $deadline);

        if (!$date || $date->format("Y-m-d") !== $deadline) {
            sendError(400, "Format deadline harus YYYY-MM-DD.");
        }
    }

    return [
        "title" => $title,
        "description" => $description,
        "deadline" => $deadline,
        "category" => $category
    ];
}

function getAllTasks($conn, $category) {
    if ($category === null) {
        $query = $conn->prepare("SELECT * FROM tasks ORDER BY deadline ASC");
    } else {
        checkCategory($category);

        $query = $conn->prepare("SELECT * FROM tasks WHERE category = ? ORDER BY deadline ASC");
        $query->bind_param("s", $category);
    }

    $query->execute();

    return $query->get_result()->fetch_all(MYSQLI_ASSOC);
}

function addTask($conn, $task) {
    $query = $conn->prepare(
        "INSERT INTO tasks (title, description, deadline, category)
        VALUES (?, ?, NULLIF(?, ''), ?)"
    );
    $query->bind_param(
        "ssss",
        $task["title"],
        $task["description"],
        $task["deadline"],
        $task["category"]
    );
    $query->execute();

    return $conn->insert_id;
}

function updateTask($conn, $id, $task) {
    $query = $conn->prepare(
        "UPDATE tasks
        SET title = ?, description = ?, deadline = NULLIF(?, ''), category = ?
        WHERE id = ?"
    );
    $query->bind_param(
        "ssssi",
        $task["title"],
        $task["description"],
        $task["deadline"],
        $task["category"],
        $id
    );
    $query->execute();
}

function deleteTask($conn, $id) {
    $query = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
}

try {
    require_once "config.php";

    $method = $_SERVER["REQUEST_METHOD"];
    $id = $_GET["id"] ?? null;

    // hosting gratis hanya terima get dan post
    if ($method === "POST" && isset($_GET["method"])) {
        $method = $_GET["method"];
    }

    if ($id !== null && !ctype_digit($id)) {
        sendError(400, "ID tugas tidak valid.");
    }

    // ubah dan hapus harus pakai id
    if (($method === "PUT" || $method === "DELETE") && $id === null) {
        sendError(400, "ID tugas wajib diisi.");
    }

    if ($method === "GET") {
        if ($id !== null) {
            sendResponse(200, getTask($conn, $id));
        }

        sendResponse(200, getAllTasks($conn, $_GET["category"] ?? null));
    }

    if ($method === "POST") {
        $newId = addTask($conn, getInput());

        sendResponse(201, getTask($conn, $newId));
    }

    if ($method === "PUT") {
        getTask($conn, $id);
        updateTask($conn, $id, getInput());

        sendResponse(200, getTask($conn, $id));
    }

    if ($method === "DELETE") {
        getTask($conn, $id);
        deleteTask($conn, $id);

        sendResponse(204);
    }

    // method lain ditolak
    header("Allow: GET, POST, PUT, DELETE");
    sendError(405, "Method tidak diizinkan.");

} catch (mysqli_sql_exception $error) {
    sendError(500, "Terjadi kesalahan pada database.");
}
