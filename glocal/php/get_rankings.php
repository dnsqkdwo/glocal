<?php
// php/get_rankings.php

//  헬퍼 함수 정의
function json_response($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

require 'db_config.php';

$conn = get_db_connection();
if (!$conn) {
    json_response(false, "데이터베이스 연결에 실패했습니다.");
}

// -------------------- 랭킹 조회 --------------------
// 점수(score) 내림차순, 레벨(level) 내림차순으로 상위 5개 조회
$sql = "SELECT user_id, score, level, created_at FROM game_rankings ORDER BY score DESC, level DESC, created_at ASC LIMIT 5";
$result = $conn->query($sql);

$rankings = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // 날짜 형식 변경 (YYYY.MM.DD)
        $date_formatted = date('Y.m.d', strtotime($row['created_at']));
        $rankings[] = [
            'user_id' => $row['user_id'], // username이 저장되어 있음
            'score' => (int)$row['score'],
            'level' => (int)$row['level'],
            'date' => $date_formatted
        ];
    }
}

$conn->close();

if (empty($rankings)) {
    json_response(true, "랭킹 정보 없음", []);
} else {
    json_response(true, "랭킹 조회 성공", $rankings);
}

?>