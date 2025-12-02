<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = getConnection();

// Get user data
$stmt = $conn->prepare("SELECT id, email, username, points, streak, quiz_completed FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

// Get enrolled courses
$stmt = $conn->prepare("SELECT course_id, course_title, progress, enrolled_at FROM enrolled_courses WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$courses_result = $stmt->get_result();
$enrolled_courses = $courses_result->fetch_all(MYSQLI_ASSOC);

// Get redeemed rewards
$stmt = $conn->prepare("SELECT reward_id FROM redeemed_rewards WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rewards_result = $stmt->get_result();
$redeemed_rewards = array_column($rewards_result->fetch_all(MYSQLI_ASSOC), 'reward_id');

echo json_encode([
    'success' => true,
    'user' => $user,
    'enrolled_courses' => $enrolled_courses,
    'redeemed_rewards' => $redeemed_rewards
]);

$stmt->close();
$conn->close();
?>
