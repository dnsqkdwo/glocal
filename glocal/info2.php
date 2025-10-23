<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>예방수칙 | 보이스가드</title>
    <link rel="stylesheet" href="css/00_common.css">
    <link rel="stylesheet" href="css/01_layout.css">
    <link rel="stylesheet" href="css/05_info2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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

        <!-- ------- -->
        <section>
            <div class="info-container">
                <div class="subject_box">
                    <h1>보이스피싱 예방수칙</h1>
                    <p>피해를 막는 가장 강력한 방패는 바로 '의심'입니다.</p>
                </div>
                
                <div class="prevention-grid">
                    
                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-phone-slash"></i></div>
                        <div class="card-title">의심되면 무조건 끊고 확인</div>
                        <div class="card-description">
                            경찰, 검찰, 금융기관이라며 돈을 요구하거나 특정 사이트로 접속을 유도하면 즉시 전화를 끊으세요. 공식 대표번호로 직접 전화하여 사실 여부를 확인하는 것이 가장 중요합니다.
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-id-card-clip"></i></div>
                        <div class="card-title">개인/금융 정보 절대 금지</div>
                        <div class="card-description">
                            전화, 문자, 메신저를 통해 신분증, 계좌 비밀번호, 공인인증서 비밀번호, OTP 번호 등 일체의 금융 정보를 알려주지 마세요. 기관은 절대 이런 정보를 요구하지 않습니다.
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-link-slash"></i></div>
                        <div class="card-title">출처 불명 링크·앱 설치 금지</div>
                        <div class="card-description">
                            출처가 불분명한 문자 메시지의 인터넷 주소를 클릭하거나, 앱 설치를 유도하는 경우 절대 설치하지 마세요. 이는 악성코드 설치의 주요 경로입니다.
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <div class="card-title">현금 인출 및 전달 요구 거부</div> 
                        <div class="card-description">
                            어떠한 이유로든(수사 협조, 대출 상환 등) 현금을 인출하여 특정 장소에 두거나 타인에게 전달하라는 요구는 100% 사기입니다. 절대 응하지 마세요.
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-comment-dots"></i></div>
                        <div class="card-title">가족/지인 사칭 메신저 주의</div>
                        <div class="card-description">
                            "핸드폰 고장 났으니 이 번호로 연락해", "급하게 돈이 필요하다"는 메신저(카톡, 문자)를 받으면 반드시 음성 통화로 본인 여부를 확인하세요.
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-ban"></i></div>
                        <div class="card-title">통장·카드·대출 대리 금지</div>
                        <div class="card-description">
                            고수익 아르바이트를 미끼로 통장이나 체크카드를 대여하거나, 대신 대출을 받아 전달하는 행위는 **전자금융거래법 위반**으로 처벌받을 수 있습니다.
                        </div>
                    </div>
                </div>
                
                <div class="emergency-info" style="border: 1px solid #ff7f00;">
                    <h3>보이스피싱 핵심 예방 원칙 3가지</h3>
                    <div class="contact-list" style="gap: 20px; flex-wrap: wrap;">
                        
                        <div class="contact-item">
                            <div class="number" style="color: #ff7f00;"><i class="fa-solid fa-lock"></i></div>
                            <div class="label"><span>-절대 금지-</span><br>금전/개인 금융 정보 요구에 응하지 마세요.</div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="number" style="color: #ff7f00;"><i class="fa-solid fa-phone-slash"></i></div>
                            <div class="label"><span>-끊고 확인-</span><br>일단 전화를 끊고, 공식 기관 번호로 직접 전화하세요.</div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="number" style="color: #ff7f00;"><i class="fa-solid fa-mobile-screen-button"></i></div>
                            <div class="label"><span>-앱 설치 금지-</span><br>문자로 온 출처 불명의 앱이나 링크를 누르지 마세요.</div>
                        </div>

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