<?php
// php/logout_process.php

session_start();

// 응답을 JSON 형식으로 반환하는 함수 (모든 PHP 파일에 포함)
function json_response($success, $message) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// 세션 변수 삭제
unset($_SESSION['user_id']);
unset($_SESSION['id_email']);

// 세션 자체를 파괴
session_destroy();

json_response(true, '성공적으로 로그아웃되었습니다.');
?>