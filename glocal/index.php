<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/00_common.css">
    <link rel="stylesheet" href="css/01_layout.css">
    <link rel="stylesheet" href="css/02_main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" href="images/favicon.ico">
    <title>보이스가드</title>
</head>
<body>
    <div class="wrap">
        <div class="section_icon">
            <i class="fa-solid fa-caret-down"></i>
        </div>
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
        <div class="visual">
            <img src="/images/section1.webp" alt="">
            <div class="s_text">
            <h1>보이스피싱, 알고 대비하면 막을 수 있습니다.</h1>
            <p>낯선 전화, 한 번 더 생각하세요.</p> 
        </div>
        </div>
        <section class="section2">
            <div class="section_inner">
                <div class="section2_boxes">
                    
                    <div class="animated-box" data-text="<span>피해사례</span>에 대해 <br>더 알아보기"> 
                        <div class="box-border"></div>
                        <a href="notice.php">
                            <div class="img_box">
                                <img src="images/contents1.webp" alt="">
                                <p>피해<br>사례</p> 
                            </div>
                        </a>
                    </div>
                    
                    <div class="animated-box" data-text="<span>예방수칙</span>에 대해 <br>더 알아보기">
                        <div class="box-border"></div>
                        <a href="info2.php">
                            <div class="img_box">
                                <img src="images/contents2.webp" alt="">
                                <p>예방<br>수칙</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="animated-box" data-text="<span>관련기관</span>에 대해 <br>더 알아보기">
                        <div class="box-border"></div>
                        <a href="info3.php">
                            <div class="img_box">
                                <img src="images/contents4.webp" alt="">
                                <p>관련<br>기관</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="animated-box" data-text="<span>즉시신고</span> 방법을<br> 알아보기">
                        <div class="box-border"></div>
                        <a href="info4.php">
                            <div class="img_box">
                                <img src="images/contents6.webp" alt="">
                                <p>즉시<br>신고</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div class="section2_text">
                    <p class="animated-text">보이스 피싱에 대한</p>
                    <p class="animated-text"><span class="highlight">다양한 정보</span>를</p>
                    <p class="animated-text">받아보세요</p>
                    <p class="hover-text"></p>
                </div>
            </div>
        </section>
        <section class="section3" id="section3">
            <div class="section_inner">
                <div class="section3_text">
                    <h1>
                        <span class="highlight st1">STOP</span>
                        <p class="st2">VOICE</p>
                        <p class="st3">PHISHING</p>
                    </h1>
                    <h2>
                        <b>보이스피싱</b>은 <br> <b>누구</b>에게나 일어날 수 있습니다
                    </h2>
                    <p>
                        보이스피싱의 시작은 방심에서 오는 작은 <span class="highlight">실수</span><br>
                        의심될 땐 멈추고 확인하는 신중한 <span class="highlight">대처</span><br>
                        개인정보 요구엔 단호하게 거절하는 <span class="highlight">습관</span><br>
                        의심 상황엔 즉시 112에 하는 <span class="highlight">신고</span>
                    </p>
                </div>
                <div class="section3_cards_box">
                    <div class="section3_cards">
                        <img src="/images/section3-1.webp" alt="" class="section3_img3-1">
                        <img src="/images/section3-2.webp" alt="" class="section3_img3-2">
                        <img src="/images/section3-3.webp" alt="" class="section3_img3-3">
                    </div>
                </div>
            </div>
        </section>
        <section class="section4">
            <div class="section4_slider">
                <div class="section4_text">
                    <span class="highlight">보이스피싱 체험해보기</span>
                    실제 보이스피싱 상황을 안전하게 체험해보고 <br>
                    올바른 대응 방법을 학습하세요
                </div>
                <div class="slide active">
                    <div class="section4_box">
                        <div class="section4_game">
                            <span>GAME 01</span>
                        </div>
                        <div class="section4_text2">
                            <h2>보이스피싱 <br> 타이핑 슈터 게임</h2>
                            <p>보이스피싱에 대한 기본 지식과 대응법을 퀴즈 형식<br>
                                으로 재미있게 학습합니다. 다양한 난이도의 문제를<br>
                                통해 보이스피싱 예방 상식을 키워보세요.</p>
                        </div>    
                        <div class="section4_text3">
                            <ul>
                                <li>다양한 난이도의 20가지 문제</li>
                                <li>실제 사례 기반 문제 구성</li>
                                <li>상새한 해설과 추가 정보</li>
                            </ul>
                        </div>
                        <a href="game1.php" class="game_start"><span>게임 시작하기</span></a>
                        <div class="game_img"><img src="images/game1.webp" alt=""></div>
                    </div>
                </div>

                <div class="slide">
                    <div class="section4_box">
                        <div class="section4_game">
                            <span>GAME 02</span>
                        </div>
                        <div class="section4_text2">
                            <h2>전화 대응 <br> 시뮬레이션</h2>
                            <p>실제 보이스피싱 전화를 받았을 때의 상황을 <br>
                                시뮬레이션합니다. 다양한 수법의 보이스피싱<br>
                                전화를 체험하고 올바른 대응법을 학습하세요.</p>
                        </div>    
                        <div class="section4_text3">
                            <ul>
                                <li>5가지 실제 사례 기반 시나리오</li>
                                <li>실시간 대응 선택지 제공</li>
                                <li>즉시 피드백 및 해설</li>
                            </ul>
                        </div>
                        <a href="game2.php" class="game_start"><span>게임 시작하기</span></a>
                        <div class="game_img"></div>
                    </div>
                </div>

                <div class="slide">
                    <div class="section4_box">
                        <div class="section4_game">
                            <span>GAME 03</span>
                        </div>
                        <div class="section4_text2">
                            <h2>사기 시나리오 <br>분석하기</h2>
                            <p>실제 보이스피싱 사례를 분석하고 어떤 부분이<br> 
                                의심스러운지 찾아보세요. 전문가의 해설과 함께<br>
                                사기꾼의 수법을 깊이 있게 이해할 수 있습니다.</p>
                        </div>    
                        <div class="section4_text3">
                            <ul>
                                <li>실제 사례 기반 시나리오 10개</li>
                                <li>단계별 수법 분석</li>
                                <li>의심 신호 체크리스트</li>
                            </ul>
                        </div>
                        <a href="game3.php" class="game_start"><span>게임 시작하기</span></a>
                        <div class="game_img"></div>
                    </div>
                </div>

                
                <div class="slider-controls">
                    <button id="prev_slide"><i class="fa-solid fa-caret-left"></i></button>
                    <div class="slider-dots"></div>
                    <button id="next_slide"><i class="fa-solid fa-caret-right"></i></button>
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
        <script src="js/script.js"></script>
    </div>
</body>
</html>