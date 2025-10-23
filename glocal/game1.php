<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>보이스피싱 타이핑 슈터</title>
    <link rel="stylesheet" href="css/00_common.css" />
    <link rel="stylesheet" href="css/01_layout.css" />
    <link rel="stylesheet" href="css/08_game1.css" />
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
            <div class="container" id="typing-game">
                
                <div id="start-screen" class="start-screen">
                    <h2>보이스피싱 타이핑 슈터</h2>
                    <p class="description">
                        화면에 나타나는 보이스피싱 관련 키워드 단어들을 빠르게 타이핑하여 로봇을 파괴하고 개인정보를 지키세요!
                    </p>
                    <div class="start-controls">
                        <button id="infoBtnStart" class="secondary" style="font-size: 18px; padding: 15px 30px;">게임 설명</button>
                        <button id="startGameBtn" style="font-size: 18px; padding: 15px 30px;">시작하기</button>
                        <button id="rankViewBtnStart" class="secondary" style="font-size: 18px; padding: 15px 30px;">랭킹 보기</button>
                    </div>
                    <div class="hint" style="margin-top: 50px;">
                        * 게임이 시작되면 오타를 입력할 때마다 시간이 감소합니다. 주의하세요!
                    </div>
                </div>

                <div id="game-content" style="display: none;">
                    <div class="status">
                        <div class="stat">점수: <span id="score">0</span></div>
                        <div class="stat">레벨: <span id="level">1</span></div>
                        <div class="stat">목숨: <span id="lives">3</span></div>
                        <div class="stat">남은 시간: <span id="timer">60</span>s</div>
                        <div class="controls">
                            <button id="infoBtn" class="secondary">게임 설명</button>
                            <button id="rankViewBtn" class="secondary">랭킹 보기</button>
                            <button id="startBtn">시작</button>
                            <button id="resetBtn" class="secondary">리셋</button>
                        </div>
                    </div>

                    <div class="game-area level-1" id="arena">
                        <div id="countdown" class="countdown">3</div>
                    </div>

                    <div class="input-wrap">
                        <input id="typeInput" type="text" placeholder="게임 시작 버튼을 누르세요" autocomplete="off" disabled/>
                        <button id="submitBtn" disabled>입력</button>
                    </div>

                    <div class="footer-row">
                        <div class="hint">힌트: 정확히 단어를 입력하면 해당 단어 파괴. 레벨업 시 시간이 재충전됩니다.</div>
                        <div class="small" style="margin-left:auto">단어 출처: 보이스피싱 관련 키워드 리스트</div>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="modal info-modal game-modal">
            <div class="modal-content" style="width:800px">
                <h3>보이스피싱 타이핑 슈터 게임 설명</h3>
                <p>보이스피싱 공격으로부터 개인정보를 보호하세요! 화면에 나타나는 보이스피싱 관련 키워드를 빠르게 타이핑하여 단어를 파괴해야 합니다.</p>
                <div style="text-align: left; margin-top: 15px; background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                    <h4>게임 규칙</h4>
                    <ul>
                        <li>목표: 단어가 바닥(아레나 하단)에 도달하기 전에 단어를 정확히 입력하고 Enter 또는 입력 버튼을 누르세요.</li>
                        <li>패배 조건: 목숨 3개를 모두 잃거나 시간이 0초가 되면 게임이 종료됩니다. (시간은 레벨업 시 60초로 재충전됩니다.)</li>
                        <li>단어 속도: 레벨이 올라갈수록 단어가 빨라지고, 스폰 주기가 짧아집니다.</li>
                    </ul>
                    <h4>점수 획득 및 레벨업</h4>
                    <ul>
                        <li>짧은 단어 (4자 이하): 2점</li>
                        <li>중간 단어 (5~7자): 4점</li>
                        <li>긴 단어 (8자 이상): 6점</li>
                        <li>레벨업: 총 점수 **20점**이 될 때마다 다음 레벨로 승급합니다. (예: Lv 1 &gt; Lv 2는 20점, Lv 2 &gt; Lv 3은 40점)</li>
                        <li>오타 시 패널티: 오타를 입력하거나 엔터를 누르면 시간이 4초 감소합니다.</li>
                    </ul>
                </div>
                <button id="info-modal-close" class="btn" style="margin-top: 20px;">닫기</button>
            </div>
        </div>
        
        <!-- 이게 랭킹 모달이라고 -->
         
        <div class="modal result-modal game-modal">
            <div class="modal-content">
                <h3>게임 결과</h3> 
                <p>최종 점수: <span id="final-score">0</span>점</p> 
                <p>달성 레벨: <span id="final-level">1</span></p>
                
                <h4>랭킹</h4>
                <ul id="ranking-list">
                    </ul>
                
                <button id="modal-restart" class="btn">다시 시작</button> 
                <button id="modal-close" class="secondary">닫기</button>
            </div>
        </div>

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
        <script src="js/game1.js"></script>
</body>

</html>