<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    $name    = trim($data['name'] ?? '');
    $email   = trim($data['email'] ?? '');
    $comment = trim($data['message'] ?? '');

    // Validasi input
    if (empty($name) || empty($email) || empty($comment)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Email tidak valid']);
        exit;
    }

    // Simpan ke DB
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $comment);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Feedback berhasil dikirim']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan saat mengirim feedback']);
    }

    $stmt->close();
    exit;
}

if ($method === "GET") {
    $result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
    $feedbacks = [];
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $feedbacks]);
    exit;
}

// Jika method selain GET/POST
http_response_code(405);
echo json_encode(["status" => "error", "message" => "Method not allowed"]);
