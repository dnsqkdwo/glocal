<?php
// php/forgot_process.php
session_start();
require 'db_config.php';

// 응답을 JSON 형식으로 반환
header('Content-Type: application/json');

$id_email = $_POST['forgot-id-email'] ?? '';

if (empty($id_email)) {
    json_response(false, '아이디 또는 이메일을 입력해 주세요.');
}

// 실제 환경에서는 이메일 발송 등 복잡한 절차가 필요하지만,
// 여기서는 간단히 사용자 존재 여부만 확인하고 알림 메시지를 반환합니다.

$stmt = $conn->prepare("SELECT id_email FROM users WHERE id_email = ?");
$stmt->bind_param("s", $id_email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    json_response(true, '해당 이메일로 비밀번호 재설정 링크를 발송했습니다.');
} else {
    json_response(false, '등록되지 않은 아이디 또는 이메일입니다.');
}

$stmt->close();
$conn->close();
?>