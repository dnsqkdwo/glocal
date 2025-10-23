<?php
// php/join_process.php

require_once 'db_config.php'; 
error_reporting(0); // JSON 오염 방지
header('Content-Type: application/json');

$response = []; // 최종 응답 배열

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $response = ['success' => false, 'message' => '잘못된 요청 방식입니다.'];
    echo json_encode($response);
    exit;
}

// 2. 입력 값 유효성 검사
$username = trim($_POST['join-username'] ?? '');
$id_email = trim($_POST['join-id'] ?? '');
$password = $_POST['join-password'] ?? '';

if (empty($username) || empty($id_email) || empty($password)) {
    $response = ['success' => false, 'message' => '모든 필수 입력 항목을 채워주세요.'];
    echo json_encode($response);
    exit;
}

// 3. 데이터베이스 연결 시도
$conn = get_db_connection();

if (!$conn) {
    // DB 연결 실패 (db_config.php의 get_db_connection()에서 예외 처리된 경우)
    $response = ['success' => false, 'message' => '서버 오류: 데이터베이스 연결에 실패했습니다. (DB 설정 확인 필요)'];
    echo json_encode($response);
    exit;
}

// 4. 아이디/이메일 중복 검사
$stmt = null;
try {
    // 수정: 'id' 대신 'user_id' 컬럼 사용
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE id_email = ?");
    $stmt->bind_param("s", $id_email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $response = ['success' => false, 'message' => '이미 사용 중인 아이디/이메일입니다.'];
    } else {
        // 5. 회원 정보 삽입
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->close(); // 이전 쿼리 종료
        
        // INSERT는 user_id가 AUTO_INCREMENT이므로 제외
        $stmt = $conn->prepare("INSERT INTO users (username, id_email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $id_email, $hashed_password);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => '회원가입이 성공적으로 완료되었습니다. 이제 로그인해 주세요.'];
        } else {
            // DB 쿼리 실행 자체에서 오류 발생 시
            $response = ['success' => false, 'message' => '회원가입 처리 중 데이터베이스 오류가 발생했습니다.'];
            error_log("SQL Error: " . $stmt->error); // 서버 로그에 상세 에러 기록
        }
    }
    
} catch (Exception $e) {
    // 예상치 못한 예외 처리
    $response = ['success' => false, 'message' => '처리 중 알 수 없는 서버 오류가 발생했습니다.'];
    error_log("Unexpected PHP Error: " . $e->getMessage()); // 서버 로그에 에러 기록
} finally {
    if ($stmt) $stmt->close();
    if ($conn) $conn->close();
}

// 6. 최종 JSON 응답 출력
echo json_encode($response);
exit;

// 파일 끝에는 닫는 태그를 생략합니다.