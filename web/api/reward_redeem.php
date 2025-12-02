<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$reward_id = $data['reward_id'] ?? '';
$cost = $data['cost'] ?? 0;

if (empty($reward_id) || $cost <= 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit;
}

$user_id = $_SESSION['user_id'];
$conn = getConnection();

// Check user points
$stmt = $conn->prepare("SELECT points FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user['points'] < $cost) {
    echo json_encode(['success' => false, 'message' => 'Poin tidak cukup']);
    exit;
}

// Check if already redeemed
$stmt = $conn->prepare("SELECT id FROM redeemed_rewards WHERE user_id = ? AND reward_id = ?");
$stmt->bind_param("is", $user_id, $reward_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Reward sudah ditukar']);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Deduct points
    $stmt = $conn->prepare("UPDATE users SET points = points - ? WHERE id = ?");
    $stmt->bind_param("ii", $cost, $user_id);
    $stmt->execute();
    
    // Add redeemed reward
    $stmt = $conn->prepare("INSERT INTO redeemed_rewards (user_id, reward_id) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $reward_id);
    $stmt->execute();
    
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Reward berhasil ditukar']);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Gagal menukar reward']);
}

$stmt->close();
$conn->close();
?>
