<?php
// php/save_ranking_process.php

session_start();
require_once 'db_config.php'; 
error_reporting(0);
header('Content-Type: application/json');

/**
 * JSON 형식으로 응답을 출력하고 스크립트를 종료하는 헬퍼 함수
 * @param bool $success 성공 여부
 * @param string $message 메시지
 */
function json_response($success, $message) {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// -------------------- 1. 요청 유효성 및 로그인 상태 검사 --------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "잘못된 접근입니다.");
}

// 랭킹 저장은 로그인 사용자만 허용
if (!isset($_SESSION['username'])) {
    json_response(false, "랭킹을 저장하려면 로그인이 필요합니다.");
}

$user_id = $_SESSION['username']; 
// 게임에서는 세션에 저장된 'username'을 사용하여 랭킹을 저장합니다.

$score = intval($_POST['score'] ?? 0);
$level = intval($_POST['level'] ?? 1);

if ($score <= 0) {
    json_response(false, "유효하지 않은 점수입니다.");
}

// -------------------- 2. DB 등록 --------------------
$conn = get_db_connection();
if (!$conn) {
    json_response(false, "데이터베이스 연결에 실패했습니다.");
}

$stmt = null;
try {
    // game_rankings 테이블에 user_id, score, level, played_at 저장
    $sql = "INSERT INTO game_rankings (user_id, score, level, created_at) VALUES (?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    // 'sii': user_id(string), score(integer), level(integer)
    $stmt->bind_param("sii", $user_id, $score, $level); 

    if ($stmt->execute()) {
        json_response(true, "점수 " . $score . "점이 랭킹에 성공적으로 저장되었습니다.");
    } else {
        json_response(false, "랭킹 저장 중 DB 오류가 발생했습니다: " . $stmt->error);
    }

} catch (Exception $e) {
    json_response(false, "예외 발생: " . $e->getMessage());
} finally {
    if ($stmt) $stmt->close();
    if ($conn) $conn->close();
}
?>