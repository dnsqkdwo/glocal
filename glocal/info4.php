<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>피해 신고 방법 | 보이스가드</title>
    <link rel="stylesheet" href="css/00_common.css">
    <link rel="stylesheet" href="css/01_layout.css">
    <link rel="stylesheet" href="css/05_info2.css">
    <link rel="stylesheet" href="css/07_info4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="images/favicon.ico">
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

        <section>
            <div class="info-container">
                <div class="subject_box">
                    <h1>피해 발생 시 행동 수칙</h1>
                    <p>피해를 입었을 때, 골든타임을 놓치지 않고 최대한의 피해를 구제받기 위한 단계별 행동 요령입니다.</p>
                </div>
                
                <div class="prevention-grid">
                    
                    <div class="prevention-card step-card">
                        <div class="step-number">1</div> <div class="card-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <div class="card-title">STEP 1. 즉시 지급 정지 요청 (골든타임)</div>
                        <div class="card-description">
                            <span>최우선</span>으로 사기범에게 <span>송금한 계좌</span>의 해당 <span>은행 고객센터</span>나 <span>금융감독원 (1332)</span>에 연락하여 '사기 이용 계좌'의 지급 정지를 요청합니다.<br><br>
                            **준비물** : 사기범 계좌번호, 송금 시각, 금액
                        </div>
                    </div>

                    <div class="prevention-card step-card">
                        <div class="step-number">2</div> <div class="card-icon"><i class="fa-solid fa-user-secret"></i></div>
                        <div class="card-title">STEP 2. 경찰서에 정식 신고</div>
                        <div class="card-description">
                            경찰청 <span>112</span>에 전화하여 범죄 사실을 신고하거나, <span>가까운 경찰서</span>에 방문하여 피해를 정식 접수합니다. 지급 정지 유지 및 피해 구제 절차를 위해 반드시 필요합니다.<br><br>
                            **필요** : 경찰서에서 발급하는 <span>사건사고사실확인원</span>
                        </div>
                    </div>

                    <div class="prevention-card step-card">
                        <div class="step-number">3</div> <div class="card-icon"><i class="fa-solid fa-file-invoice"></i></div>
                        <div class="card-title">STEP 3. 서류 제출 및 채권 소멸</div>
                        <div class="card-description">
                            경찰서에서 발급받은 <span>사건사고사실확인원</span>을 지급 정지시킨 <span>은행 또는 금감원</span>에 제출합니다. 이후 <span>피해금 환급을 위한 채권 소멸</span> 절차가 진행됩니다.<br><br>
                            **기간** : 서류 제출 후 2개월 간의 채권 소멸 절차가 진행됨.
                        </div>
                    </div>

                    <div class="prevention-card step-card">
                        <div class="step-number">4</div> <div class="card-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                        <div class="card-title">STEP 4. 악성 앱 삭제 및 번호 변경</div>
                        <div class="card-description">
                            스미싱이나 앱 설치 유도로 인해 휴대폰이 해킹당했을 수 있습니다. <span>118</span>에 연락해 상담 후 악성코드를 제거하고, <span>비밀번호를 모두 변경</span>하며 필요시 <span>휴대폰을 초기화</span>해야 합니다.<br><br>
                            **주의** : 해커가 녹취나 화면을 보고 있을 수 있으니 전원을 끈 후 조치.
                        </div>
                    </div>
                    
                </div>
                
                <div class="emergency-info" style="margin-top: 60px;">
                    <h3>신고 시 필수 정보</h3>
                    <div class="contact-list" style="gap: 20px; flex-wrap: wrap;">
                        <div class="contact-item"><div class="label">피해 발생 일시/장소</div></div>
                        <div class="contact-item"><div class="label">사기범이 사용한 전화번호</div></div>
                        <div class="contact-item"><div class="label">돈을 보낸 계좌 정보 (은행/계좌번호)</div></div>
                        <div class="contact-item"><div class="label">송금 금액 및 시간</div></div>
                        <div class="contact-item"><div class="label">사기범과의 대화 녹취록/문자 내용</div></div>
                    </div>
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