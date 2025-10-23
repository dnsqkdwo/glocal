<?php
// php/db_config.php

// 이 줄 앞뒤에 공백이나 줄바꿈이 없는지 다시 한번 확인하세요!

// XAMPP 기본 MySQL/MariaDB 설정
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // XAMPP 기본 사용자
define('DB_PASS', '');               // XAMPP 기본 비밀번호 (없음)
define('DB_NAME', 'voiceguard_db');  // 실제 DB 이름으로 변경했는지 확인!

/**
 * 데이터베이스 연결 함수
 * @return mysqli|null 연결 객체 또는 실패 시 null
 */
function get_db_connection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        // 연결 실패 시 로그에 기록
        error_log("Database Connection Failed: " . $conn->connect_error);
        return null; 
    }
    
    // 문자셋 설정
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// 파일 끝에는 닫는 태그를 생략합니다.


