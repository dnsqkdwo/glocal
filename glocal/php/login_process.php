<?php
// php/login_process.php

require_once 'db_config.php'; // DB 설정 파일 포함
error_reporting(0);
header('Content-Type: application/json');

session_start(); // 세션 시작

$response = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $response = ['success' => false, 'message' => '잘못된 요청 방식입니다.'];
    echo json_encode($response);
    exit;
}

// 1. 입력 값 가져오기
$id_email = trim($_POST['login-id'] ?? '');
$password = $_POST['login-password'] ?? '';

if (empty($id_email) || empty($password)) {
    $response = ['success' => false, 'message' => '아이디/이메일과 비밀번호를 모두 입력해 주세요.'];
    echo json_encode($response);
    exit;
}

// 2. 데이터베이스 연결 시도
$conn = get_db_connection();

if (!$conn) {
    $response = ['success' => false, 'message' => '서버 오류: 데이터베이스 연결에 실패했습니다.'];
    echo json_encode($response);
    exit;
}

$stmt = null;
try {
    // 3. 사용자 정보 조회 (id_email로 검색)
    // 중요: user_id, username, password를 모두 가져와야 함
    $sql = "SELECT user_id, username, password FROM users WHERE id_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // 4. 비밀번호 검증 (DB에 저장된 해시 값과 입력된 비밀번호 비교)
        if (password_verify($password, $user['password'])) {
            
            // 5. 로그인 성공: 세션 설정
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            
            $response = ['success' => true, 'message' => $user['username'] . '님, 환영합니다!', 'redirect' => 'index.php'];

        } else {
            // 비밀번호 불일치
            $response = ['success' => false, 'message' => '아이디 또는 비밀번호가 올바르지 않습니다.'];
        }
    } else {
        // 아이디/이메일 없음
        $response = ['success' => false, 'message' => '아이디 또는 비밀번호가 올바르지 않습니다.'];
    }

} catch (Exception $e) {
    // 예외 발생 시 (SQL 에러 등)
    $response = ['success' => false, 'message' => '로그인 처리 중 알 수 없는 서버 오류가 발생했습니다.'];
    error_log("Login Error: " . $e->getMessage()); // 서버 로그에 기록하여 확인
} finally {
    if ($stmt) $stmt->close();
    if ($conn) $conn->close();
}

// 6. 최종 JSON 응답 출력
echo json_encode($response);
exit;

// 파일 끝에는 닫는 태그를 생략합니다.