<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관련 기관 소개 | 보이스가드</title>
    <link rel="stylesheet" href="css/00_common.css">
    <link rel="stylesheet" href="css/01_layout.css">
    <link rel="stylesheet" href="css/05_info2.css">
    <link rel="stylesheet" href="css/06_info3.css">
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
                    <h1>피해 구제 및 방지 관련 기관</h1>
                    <p>피해 유형과 구제 단계에 따라 도움을 받을 수 있는 주요 기관과 그 역할을 확인하세요.</p>
                </div>
                
                <div class="prevention-grid">
                    
                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="card-title">1. 경찰청 (수사 및 긴급 조치)</div>
                        <div class="card-description">
                            - 사건 접수, 범인 검거, 피해 수사 및 처벌.<br>
                            - 피해 발생 시 <span>112 신고</span>를 통해 지급 정지 조치와 함께 수사를 개시하는 핵심 기관입니다.<br><br>
                            *긴급 신고: 112<br>
                            *사이버 신고: 사이버수사국(ECRM)
                            <a href="https://ecrm.police.go.kr" target="_blank" style="color:var(--accent); display:block; margin-top:5px;">[온라인 신고 바로가기]</a>
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-coins"></i></div>
                        <div class="card-title">2. 금융감독원 (지급정지 및 구제)</div>
                        <div class="card-description">
                            - 금융사기 피해 접수 및 상담, <span>지급정지 및 채권소멸 절차</span> 진행. <br>
                            - 돈이 이체되었을 때 법적 구제를 위한 절차를 안내합니다.<br><br>
                            *전화: 1332 (피해신고 및 상담)<br>
                            *온라인: 금융감독원 파인
                            <a href="https://fine.fss.or.kr" target="_blank" style="color:var(--accent); display:block; margin-top:5px;">[파인 웹사이트]</a>
                        </div>
                    </div>
                    
                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-building-columns"></i></div>
                        <div class="card-title">3. 거래 은행/금융사 (즉시 대응)</div>
                        <div class="card-description">
                            - 계좌 이체가 발생했을 경우, <span>가장빠르게</span> 해당 은행의 고객센터에 연락하여 **계좌 지급 정지**를 요청할 수 있습니다. <br>
                            - 1차적인 피해 확산을 막습니다.<br><br>
                            *조치: 해당 계좌 고객센터 즉시 연락<br>
                            *필요: 사기범에게 송금한 시간 및 금액 정보
                        </div>
                    </div>
                    
                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-server"></i></div>
                        <div class="card-title">4. 한국인터넷진흥원 (KISA)</div>
                        <div class="card-description">
                            - 스미싱, 악성 앱 유포 등 <span>사이버 공격 신고</span> 접수. <br>
                            - 보이스피싱에 이용된 **전화번호 이용 중지** 요청 등 기술적 피해에 대응합니다.<br><br>
                            *전화: 118 (사이버 민원센터)<br>
                            *온라인: 보호나라 홈페이지
                            <a href="https://www.boho.or.kr" target="_blank" style="color:var(--accent); display:block; margin-top:5px;">[보호나라 웹사이트]</a>
                        </div>
                    </div>

                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-tower-broadcast"></i></div>
                        <div class="card-title">5. 과학기술정보통신부 (통신 규제)</div>
                        <div class="card-description">
                            - 불법(VoIP) 전화, 변작(변조)된 발신번호 등을 차단하고 통신 서비스를 규제하여 보이스피싱의 <span>기술적 기반을 약화</span>시킵니다. <br>
                            - KISA를 통해 신고가 접수됩니다.<br><br>
                            *관련 기관: 한국정보통신진흥협회 (KAIT)<br>
                            *업무: 보이스피싱 관련 제도 개선 및 통신 서비스 규제
                        </div>
                    </div>
                    
                    <div class="prevention-card">
                        <div class="card-icon"><i class="fa-solid fa-comments"></i></div>
                        <div class="card-title">6. 한국소비자원 (사기 피해 상담)</div>
                        <div class="card-description">
                            - 보이스피싱을 포함한 각종 <span>소비자 피해에 대한 상담</span> 및 정보 제공. <br>
                            - 직접적인 구제 절차보다는 예방 교육, 피해 사례 공유, 법률 상담 연계 역할을 수행합니다.<br><br>
                            *전화: 1372 (소비자 상담센터)<br>
                            *온라인: 소비자24
                            <a href="https://www.consumer.go.kr" target="_blank" style="color:var(--accent); display:block; margin-top:5px;">[소비자24 웹사이트]</a>
                        </div>
                    </div>

                </div>
                
                <div class="emergency-info">
                    <h3>피해 발생 시 긴급 연락처 요약</h3>
                    <div class="contact-list">
                        <div class="contact-item">
                            <div class="number">112</div>
                            <div class="label">경찰청 (범죄 신고/수사)</div>
                        </div>
                        <div class="contact-item">
                            <div class="number">1332</div>
                            <div class="label">금융감독원 (지급 정지/상담)</div>
                        </div>
                        <div class="contact-item">
                            <div class="number">118</div>
                            <div class="label">KISA (악성코드 신고)</div>
                        </div>
                        <div class="contact-item">
                            <div class="number">1372</div>
                            <div class="label">소비자원 (상담/정보)</div>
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