<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$course_id = $data['course_id'] ?? '';
$course_title = $data['course_title'] ?? '';

if (empty($course_id) || empty($course_title)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = getConnection();

// Check if already enrolled
$stmt = $conn->prepare("SELECT id FROM enrolled_courses WHERE user_id = ? AND course_id = ?");
$stmt->bind_param("is", $user_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Sudah terdaftar di kursus ini']);
    exit;
}

// Enroll course
$progress = rand(0, 30);
$stmt = $conn->prepare("INSERT INTO enrolled_courses (user_id, course_id, course_title, progress) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $user_id, $course_id, $course_title, $progress);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Berhasil mendaftar kursus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mendaftar kursus']);
}

$stmt->close();
$conn->close();
?>
