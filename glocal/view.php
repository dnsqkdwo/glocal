<?php
session_start();
include_once 'php/db_config.php'; 

// [필수 추가] DB 연결 객체를 생성하고 $conn 변수에 할당합니다.
$conn = get_db_connection(); 

// 1. URL에서 게시물 ID 가져오기
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id == 0) { header("Location: notice.php"); exit(); }

$post = null;

//  [필수 추가] DB 연결 실패 시 이후 DB 작업(트랜잭션/prepare)을 건너뛰는 로직
if (!$conn) {
    // DB 연결 실패 시 에러 로그만 남기고 HTML 로딩을 진행
    error_log("view.php: Database Connection Failed.");
    // $post는 null 상태로 유지되어 아래에서 notice.php로 리다이렉트됨
} else {
    // 2. 게시물 정보 조회 및 조회수 증가 처리
    try {
        $conn->begin_transaction();

        // A. 조회수 (views) 증가
        $update_stmt = $conn->prepare("UPDATE board SET views = views + 1 WHERE id = ?");
        $update_stmt->bind_param("i", $post_id);
        $update_stmt->execute();
        $update_stmt->close();
        
        // B. 게시물 상세 정보 조회
        $select_stmt = $conn->prepare("SELECT id, title, content, user_id, created_at, views, image_file FROM board WHERE id = ?");
        $select_stmt->bind_param("i", $post_id);
        $select_stmt->execute();
        $result = $select_stmt->get_result();
        
        if ($result->num_rows > 0) {
            $post = $result->fetch_assoc();
        }
        $select_stmt->close();
        
        $conn->commit();
        
    } catch (Exception $e) {
        $conn->rollback();
        error_log("게시물 조회/조회수 증가 오류: " . $e->getMessage());
    }

    $conn->close();
}


if ($post === null) { header("Location: notice.php"); exit(); }

$return_url = 'notice.php' . (isset($_GET['page']) ? '?page=' . htmlspecialchars($_GET['page']) : '');
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/00_common.css">
    <link rel="stylesheet" href="css/01_layout.css">
    <link rel="stylesheet" href="css/04_notice.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="images/favicon.ico">
    <title><?php echo htmlspecialchars($post['title']); ?> | 피해공유 게시판 | 보이스가드</title>
    <style> 
        /* view.php 전용 스타일 (notice.css에 병합하는 것도 가능) */
        .post-view-container {
            width: 100%;
            max-width: 1000px;
            padding: 40px 20px;
            margin: 0 auto;
            background: #1a1c30;
            border-radius: 8px;
            color: #ccc;
        }
        .post-view-header {
            border-bottom: 2px solid #222;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .post-view-title {
            color: white;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .post-info {
            font-size: 14px;
            color: #888;
            display: flex;
            justify-content: space-between;
        }
        .post-info span { margin-right: 15px; }
        .post-view-content {
            line-height: 1.8;
            min-height: 200px;
            color: #fff;
            padding: 20px 0;
            border-bottom: 1px solid #222;
            margin-bottom: 20px;
        }
        .post-actions { text-align: right; }
        .list-btn {
            background-color: #FA693D;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .list-btn:hover { background-color: #e55c32; }
    </style>
</head>
<body>
    <div class="wrap">
        <section class="board-section" style="min-height: 80vh;">
            <div class="board-container">
                <div class="post-view-container">
                    <div class="post-view-header">
                        <h1 class="post-view-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                        <div class="post-info">
                            <div>
                                <span>작성자: <?php echo htmlspecialchars($post['user_id']); ?></span>
                                <span>작성일: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
                            </div>
                            <span>조회수: <?php echo htmlspecialchars($post['views']); ?></span>
                        </div>
                    </div>
                    
                    <div class="post-view-content">
                        <?php if (!empty($post['image_file'])): ?>
                            <div class="post-image" style="text-align: center; margin-bottom: 20px;">
                                <img src="uploads/<?php echo htmlspecialchars($post['image_file']); ?>" 
                                     alt="첨부 이미지" 
                                     style="max-width: 100%; height: auto; border: 1px solid #333; border-radius: 5px;" />
                            </div>
                        <?php endif; ?>
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?> 
                    </div>

                    <div class="post-actions">
                        <a href="<?php echo $return_url; ?>" class="list-btn" style="text-align:center">목록으로</a>
                    </div>
                </div>
            </div>
        </section>
        </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/sub_script.js"></script>
</body>
</html>