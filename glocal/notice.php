<?php
session_start();
include_once 'php/db_config.php'; 

// [필수 수정] DB 연결 객체를 생성하고 $conn 변수에 할당합니다.
$conn = get_db_connection();

// 연결 실패 시 에러 처리 (prepare() 호출 방지)
if (!$conn) {
    // DB 연결 실패 시 게시글을 빈 배열로 초기화하고, 총 게시글 수를 0으로 설정하여 
    // 이후의 DB 작업을 모두 건너뛰고 오류 없이 HTML을 표시하도록 합니다.
    $posts = [];
    $total_posts = 0;
    $total_pages = 0;
    $current_page = 1;
} else {
    // ------------------------------------
    // 1. URL 파라미터 가져오기 및 설정 (기존 로직)
    // ------------------------------------
    
    // 정렬 기준: 기본값은 최신순 (id DESC)
    $sort = $_GET['sort'] ?? 'latest'; 
    $order_by = 'id DESC';

    switch ($sort) {
        case 'views':
            $order_by = 'views DESC'; // 조회수순
            break;
        case 'title_asc':
            $order_by = 'title ASC'; // 제목 오름차순
            break;
        case 'oldest':
            $order_by = 'id ASC';    // 오래된순
            break;
        case 'latest':
        default:
            $order_by = 'id DESC';   // 최신순 (기본값)
            break;
    }

    // 검색 설정
    $search_query = trim($_GET['search'] ?? '');
    $where_clause = ''; // SQL WHERE 절
    $bind_params = [];  // SQL 바인딩 파라미터
    $bind_types = '';   // SQL 바인딩 타입

    if (!empty($search_query)) {
        // 제목(title) 또는 내용(content)에서 검색
        $where_clause = ' WHERE title LIKE ? OR content LIKE ? ';
        $search_param = '%' . $search_query . '%';
        
        // 바인딩할 파라미터와 타입 설정
        $bind_params = [$search_param, $search_param];
        $bind_types = 'ss'; 
    }

    // ------------------------------------
    // 2. 페이지네이션 및 게시글 데이터 불러오기
    // ------------------------------------

    // 전체 게시글 수 계산 (검색 조건 반영)
    $total_sql = "SELECT COUNT(id) AS total FROM board" . $where_clause;
    $total_stmt = $conn->prepare($total_sql); // 🚨 이제 $conn이 null이 아닙니다!

    if (!empty($search_query)) {
        $total_stmt->bind_param($bind_types, ...$bind_params);
    }
    $total_stmt->execute();
    $total_result = $total_stmt->get_result();
    $total_row = $total_result->fetch_assoc();
    $total_posts = $total_row['total'];
    $total_stmt->close();


    // 페이지네이션 설정
    $posts_per_page = 10;
    $current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $total_pages = ceil($total_posts / $posts_per_page);
    $start_from = ($current_page - 1) * $posts_per_page;


    // 현재 페이지의 게시글 데이터 조회 (검색 조건 및 정렬 기준 반영)
    // LIMIT와 OFFSET은 항상 정수(i)로 바인딩되어야 합니다.
    $sql = "SELECT id, title, user_id, created_at, views FROM board" . $where_clause . " ORDER BY " . $order_by . " LIMIT ?, ?";
    $stmt = $conn->prepare($sql);

    // 바인딩 파라미터 순서: 검색어(2개) -> LIMIT (start_from) -> LIMIT (posts_per_page)
    if (!empty($search_query)) {
        $bind_params[] = $start_from;
        $bind_params[] = $posts_per_page;
        $bind_types .= 'ii';
        $stmt->bind_param($bind_types, ...$bind_params);
    } else {
        // 검색어가 없으면 LIMIT만 바인딩
        $stmt->bind_param("ii", $start_from, $posts_per_page);
    }


    $stmt->execute();
    $result = $stmt->get_result();
    $posts = [];
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
    $stmt->close();
}

// 참고: HTML에서 페이지네이션/정렬/검색 링크를 만들 때 현재 $search_query와 $sort 값을 유지해야 합니다.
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
    <title>피해공유 게시판 | 보이스가드</title>
</head>
<body>
    <div class="wrap">
        <div class="modal auth-modal">
            <div class="modal-content">
                <div class="tab-menu">
                    <button class="tab-link active" data-tab="login">로그인</button> 
                    <button class="tab-link" data-tab="join">회원가입</button>
                </div>

                <div class="tab-content active" id="login">
                    <form id="login-form" action="php/login_process.php" method="POST"> 
                        <div class="input-group">
                            <input id="login-id" name="login-id" type="text" placeholder="아이디 / 이메일" required />
                            <i class="fa-solid fa-user input-icon user"></i>
                        </div>
                        <div class="input-group">
                            <input id="login-password" name="login-password" type="password" placeholder="비밀번호" required />
                            <i 
                                class="fa-solid fa-eye-slash input-icon toggle-password" 
                                data-target="login-password"
                            ></i>
                        </div>
                        <div class="remember-row">
                            <input id="remember" name="remember" type="checkbox" />
                            <label for="remember">아이디 저장</label>
                        </div>
                        <button type="submit" class="btn login-submit">로그인</button>
                        <a href="#" class="forgot" data-tab="forgot">비밀번호를 잊으셨나요?</a>
                    </form>
                </div>

                <div class="tab-content" id="join">
                    <form id="join-form" action="php/join_process.php" method="POST">
                        <div class="input-group">
                            <input id="join-username" name="join-username" type="text" placeholder="사용자명" required />
                            <i class="fa-solid fa-signature input-icon user"></i> </div>

                        <div class="input-group">
                            <input id="join-id" name="join-id" type="text" placeholder="아이디 / 이메일" required />
                            <i class="fa-solid fa-user input-icon user"></i>
                        </div>
                        <div class="input-group">
                            <input id="join-password" name="join-password" type="password" placeholder="비밀번호" required />
                            <i 
                                class="fa-solid fa-eye-slash input-icon toggle-password" 
                                data-target="join-password"
                            ></i>
                        </div>
                        <button type="submit" class="btn join-submit">회원가입</button>
                        <a href="#" class="forgot" data-tab="login">이미 계정이 있으신가요?</a>
                    </form>
                </div>

                <div class="tab-content" id="forgot">
                    <h3>비밀번호 찾기</h3>
                    <form id="forgot-form" action="php/forgot_process.php" method="POST">
                        가입 시 사용한 아이디 또는 이메일을 입력해 주세요.
                        <div class="input-group">
                            <input id="forgot-id-email" name="forgot-id-email" type="text" placeholder="아이디 / 이메일" required />
                            <i class="fa-solid fa-user input-icon user"></i>
                        </div>
                        <button type="submit" class="btn forgot-submit">비밀번호 재설정</button>
                    </form>
                    <a href="#" class="forgot" data-tab="login">로그인으로 돌아가기</a>
                </div>

                <button class="close-modal">X</button>
            </div>
        </div>
        <div class="modal write-modal">
            <div class="modal-content">
                <h3>새 글 작성</h3>
                <form id="write-form" action="php/write_post_process.php" method="POST" enctype="multipart/form-data">
                    <div class="input-group">
                        <input id="post-title" name="post-title" type="text" placeholder="제목을 입력하세요 (필수)" required />
                    </div>
                    
                    <div class="input-group file-upload-group">
                        <label for="post-image" class="file-label">이미지 첨부 (선택)</label>
                        <input id="post-image" name="post-image" type="file" accept="image/*" />
                    </div>
                    
                    <div class="input-group">
                        <textarea id="post-content" name="post-content" rows="10" placeholder="내용을 입력하세요 (필수)" required></textarea>
                    </div>
                    <button type="submit" class="btn submit-post">등록</button>
                </form>
                <button class="close-modal">X</button>
            </div>
        </div>
        <header id="header" class="transparent-header">
            <div class="header-overlay"></div>
            <div class="inner">
                <div class="logo">
                    <a href="index.php?scroll=home" class="logo-link"><img src="/images/logo.webp" alt="보이스가드"></a>
                </div>
                
                <nav class="nav-menu">
                    <a href="index.php?scroll=home" class="logo-link">홈</a>
                    <a href="sub1.php">보이스피싱이란?</a>
                    <a href="notice.php">피해공유 </a>
                    <a href="index.php?scroll=4" class="scroll-to-section">체험해보기</a>                
                </nav>
                
                <div class="auth-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="#" class="logout-btn btn join-btn">로그아웃</a>
                    <?php else: ?>
                        <a href="#" class="login-open">로그인</a>
                        <a href="#" class="join-btn">회원가입</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>
        
        <section class="board-section">
            <div class="board-container">
                <h2 class="board-title">피해공유 게시판</h2>
                <p class="board-subtitle">피해 사례를 공유하는 게시판</p>
                
                <div class="search-and-sort">
                    <div>
                        <form id="sort-form" action="notice.php" method="GET" style="display: inline-block;">
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                            <select name="sort" onchange="this.form.submit()" class="sort-select">
                                <option value="latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>최신순</option>
                                <option value="views" <?php echo $sort == 'views' ? 'selected' : ''; ?>>조회수순</option>
                                <option value="title_asc" <?php echo $sort == 'title_asc' ? 'selected' : ''; ?>>제목순 (가나다)</option>
                                <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>오래된순</option>
                            </select>
                        </form>
                        <form id="search-form" action="notice.php" method="GET" class="search-form">
                            <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                            <input type="text" name="search" placeholder="제목 또는 내용 검색..." 
                                   value="<?php echo htmlspecialchars($search_query); ?>" class="search-input">
                            <button type="submit" class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                            <?php if (!empty($search_query)): ?>
                                <button type="button" class="reset-search-btn" onclick="location.href='notice.php?sort=<?php echo htmlspecialchars($sort); ?>'">X</button>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="board-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="btn write-post-btn">글쓰기</button>
                    <?php else: ?>
                        <p class="login-prompt">글쓰기는 <a href="#" class="login-open">로그인</a> 후 이용 가능합니다.</p>
                    <?php endif; ?>
                </div>
                </div>

                <table class="board-table">
                    <thead>
                        <tr>
                            <th style="width: 10%;">번호</th>
                            <th style="width: 50%; text-align: left; padding-left: 20px;">제목</th>
                            <th style="width: 15%;">작성자</th>
                            <th style="width: 15%;">작성일</th>
                            <th style="width: 10%;">조회수</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($posts) > 0): ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($post['id']); ?></td> 
                                    <td><a href="view.php?id=<?php echo $post['id']; ?>&page=<?php echo $current_page; ?>" class="post-title-link"><?php echo htmlspecialchars($post['title']); ?></a></td>
                                    <td><?php echo htmlspecialchars($post['user_id']); ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($post['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($post['views']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="color:#777; padding: 50px;">등록된 게시글이 없습니다.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="pagination">
                    <?php
                    // 페이지네이션 로직 (이전 응답과 동일)
                    $base_query = "&sort=" . htmlspecialchars($sort) . "&search=" . htmlspecialchars($search_query);
                    $page_range = 2;
                    $start_page = max(1, $current_page - $page_range);
                    $end_page = min($total_pages, $current_page + $page_range);

                    if ($end_page - $start_page < $page_range * 2) {
                        $start_page = max(1, $end_page - $page_range * 2);
                        $end_page = min($total_pages, $start_page + $page_range * 2);
                    }
                    ?>
                    <button class="page-btn double-left" onclick="location.href='notice.php?page=1<?php echo $base_query; ?>'" <?php echo $current_page == 1 ? 'disabled' : ''; ?>>&laquo;</button>
                    <button class="page-btn left" onclick="location.href='notice.php?page=<?php echo max(1, $current_page - 1); ?><?php echo $base_query; ?>'" <?php echo $current_page == 1 ? 'disabled' : ''; ?>>&lt;</button>
                                    
                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                    <button class="page-dot <?php echo ($i == $current_page) ? 'active' : ''; ?>" onclick="location.href='notice.php?page=<?php echo $i; ?><?php echo $base_query; ?>'">
                        <?php echo $i; ?>
                    </button>
                    <?php endfor; ?>
                    
                    <button class="page-btn right" onclick="location.href='notice.php?page=<?php echo min($total_pages, $current_page + 1); ?><?php echo $base_query; ?>'" <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>>&gt;</button>
                    <button class="page-btn double-right" onclick="location.href='notice.php?page=<?php echo $total_pages; ?><?php echo $base_query; ?>'" <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>>&raquo;</button>
                </div>
            </div>
        </section>

        <footer>
            <div class="footer_inner">
                <div class="footer_content">
                    <div class="footer_box">
                        <div class="logo"><img src="images/logo.webp" alt=""></div>
                        <p>인천광역시 부평구 화랑로 111 <br>
                            (산곡동, 인평자동차고등학교) 21373
                        </p>
                        <div class="call">
                            대표번호 032-517-0721
                        </div>
                    </div>
                    <div class="footer_box"><a href="notice.php"><p>피해사례</p></a></div>
                    <div class="footer_box"><a href="info2.php"><p>예방수칙</p></a></div>
                    <div class="footer_box"><a href="info3.php"><p>관련기관</p></a></div>
                    <div class="footer_box"><a href="info4.php"><p>피해신고</p></a></div>
                    <div class="footer_box">
                        <a href="sub1.php"><p>보이스피싱이란?</p></a>
                        <div class="sns">
                            <a href="https://www.ice.go.kr/ice/index.do"><img src="images/sns1.webp" alt=""></a>
                            <a href="https://www.instagram.com/inpyung_high_school/"><img src="images/sns2.webp" alt=""></a>
                            <a href="https://www.youtube.com/channel/UCASZzXJeT1PAepvO5RCKuFA"><img src="images/sns3.webp" alt=""></a>
                        </div>
                    </div>
                    <div class="footer_box">
                        <a href="#"><p>개인정보처리방침</p></a>
                        <a href="#"><p>이용약관</p></a>
                        <a href="#"><p>면책 고지</p></a> 
                        <select name="fam" id="fam" onchange="if(this.value) { window.open(this.value, '_blank'); }">
                            <option value="">패밀리사이트</option> <option value="https://www.fss.or.kr">금융감독원</option>
                            <option value="https://ecrm.police.go.kr">경찰국 사이버수사국</option>
                            <option value="https://www.kisa.or.kr">한국인터넷진흥원(KISA)</option>
                            <option value="https://www.fsec.or.kr">금융보안원</option>
                            <option value="https://www.kftc.or.kr">금융결제원</option>
                        </select>
                    </div>
                </div>
                <div class="copyright">
                    <p>Copyright 2025. 보이스가드. All Rights Reserved</p>
                </div>
            </div>
        </footer>
        </div> 
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="js/sub_script.js"></script>
</body> 
</html>