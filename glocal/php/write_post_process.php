<?php
// php/write_post_process.php

session_start(); // 세션 시작
require_once 'db_config.php'; 
error_reporting(0);
header('Content-Type: application/json');


// -------------------- 1. 로그인 상태 및 유효성 검사 --------------------

function json_response($success, $message, $data = []) {
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "잘못된 접근입니다.");
}

// 로그인 상태 확인: 세션에 username이 없으면 글쓰기 불가
if (!isset($_SESSION['username'])) {
    json_response(false, "로그인 후 글을 작성할 수 있습니다.");
}

// 세션에서 작성자명(username)을 가져옵니다.
$author_username = $_SESSION['username']; 

$title = trim($_POST['post-title'] ?? '');
$content = trim($_POST['post-content'] ?? '');

// 작성자명은 세션에서 가져오므로, 제목과 내용만 유효성 검사합니다.
if (empty($title) || empty($content)) {
    json_response(false, "제목과 내용을 모두 입력해주세요.");
}

// -------------------- 2. 파일 업로드 처리 --------------------
$uploaded_file_name = null;
$upload_dir = '../uploads/'; 

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_FILES['post-image']) && $_FILES['post-image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['post-image'];

    // 파일 타입 및 크기 검사
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $max_file_size = 5 * 1024 * 1024; // 5MB

    $file_info = pathinfo($file['name']);
    $file_extension = strtolower($file_info['extension']);

    if (!in_array($file_extension, $allowed_extensions)) {
        json_response(false, "허용되지 않는 파일 형식입니다. (JPG, PNG, GIF만 가능)");
    }
    if ($file['size'] > $max_file_size) {
        json_response(false, "파일 크기가 5MB를 초과합니다.");
    }

    // 파일명 생성: 충돌 방지를 위해 고유한 이름 사용
    $new_file_name = uniqid('post_') . "." . $file_extension;
    $upload_path = $upload_dir . $new_file_name;

    // 파일 이동
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        $uploaded_file_name = $new_file_name;
    } else {
        json_response(false, "파일 업로드에 실패했습니다. 폴더 권한을 확인하세요.");
    }
}

// -------------------- 3. DB 등록 --------------------
$conn = get_db_connection();
if (!$conn) {
    json_response(false, "데이터베이스 연결에 실패했습니다.");
}

$stmt = null;
try {
    // user_id 컬럼에 세션에서 가져온 $author_username을 사용
    $sql = "INSERT INTO board (user_id, title, content, image_file, created_at) VALUES (?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    // user_id는 $author_username (문자열, s)로 바인딩
    $stmt->bind_param("ssss", $author_username, $title, $content, $uploaded_file_name); 

    if ($stmt->execute()) {
        json_response(true, "게시글이 성공적으로 작성되었습니다.");
    } else {
        // DB 실행 오류
        error_log("게시글 DB 등록 오류: " . $stmt->error);
        json_response(false, "게시글 작성 중 오류가 발생했습니다. (DB 오류)");
    }

} catch (Exception $e) {
    // 예외 발생 (DB 연결 문제 등)
    error_log("게시글 작성 예외: " . $e->getMessage());
    json_response(false, "서버 오류로 인해 게시글을 작성할 수 없습니다.");
} finally {
    if ($stmt) $stmt->close();
    if ($conn) $conn->close();
}
?>