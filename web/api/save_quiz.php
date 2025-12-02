<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$score = $data['score'] ?? 0;
$points = $data['points'] ?? 0;
$streak = $data['streak'] ?? 0;

$user_id = $_SESSION['user_id'];
$conn = getConnection();

// Save quiz history
$stmt = $conn->prepare("INSERT INTO quiz_history (user_id, score, points_earned) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $score, $points);
$stmt->execute();

// Update user points and stats
$stmt = $conn->prepare("UPDATE users SET points = points + ?, streak = ?, quiz_completed = quiz_completed + 1 WHERE id = ?");
$stmt->bind_param("iii", $points, $streak, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Quiz berhasil disimpan']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan quiz']);
}

$stmt->close();
$conn->close();
?>
