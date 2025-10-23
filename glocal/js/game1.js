// game.js 

(() => {
    // ----------------------------------------------------------------------
    // 1. DOM 요소 및 상수 정의
    // ----------------------------------------------------------------------
    const arena = document.getElementById('arena');
    const scoreEl = document.getElementById('score');
    const levelEl = document.getElementById('level');
    const livesEl = document.getElementById('lives');
    const timerEl = document.getElementById('timer');
    
    //  게임 시작/게임 컨텐츠 요소 추가
    const startScreen = document.getElementById('start-screen');
    const gameContent = document.getElementById('game-content');
    
    //  시작 화면 버튼
    const startGameBtn = document.getElementById('startGameBtn');
    const infoBtnStart = document.getElementById('infoBtnStart');
    const rankViewBtnStart = document.getElementById('rankViewBtnStart');
    
    //  게임 컨텐츠 내 버튼
    const startBtn = document.getElementById('startBtn');
    const resetBtn = document.getElementById('resetBtn');
    const input = document.getElementById('typeInput');
    const submitBtn = document.getElementById('submitBtn');
    const countdownEl = document.getElementById('countdown');

    //  모달 버튼 및 요소
    const infoBtn = document.getElementById('infoBtn');
    const rankViewBtn = document.getElementById('rankViewBtn');
    const resultModal = document.querySelector('.result-modal');
    const infoModal = document.querySelector('.info-modal'); 
    
    const finalScoreEl = document.getElementById('final-score');
    const finalLevelEl = document.getElementById('final-level');
    const rankingListEl = document.getElementById('ranking-list');
    
    const modalRestartBtn = document.getElementById('modal-restart');
    const modalCloseBtn = document.getElementById('modal-close');
    const infoModalCloseBtn = document.getElementById('info-modal-close'); 
    
    //  모달 내부 동적 변경을 위한 요소 선택
    const modalTitleEl = resultModal.querySelector('h3');
    const scoreDisplayEl = resultModal.querySelector('p:nth-of-type(1)'); 
    const levelDisplayEl = resultModal.querySelector('p:nth-of-type(2)');
    const rankingHeaderEl = resultModal.querySelector('h4');


    // ----------------------------------------------------------------------
    //  단어 목록
    // ----------------------------------------------------------------------
    const WORDS_L1 = [ // 초급 (4자 이하)
        "주의", "확인", "의심", "전화", "금지", "조심", "비밀", "은행", "문자", "차단",
        "신고", "사기", "경고", "피해", "정지", "해킹", "가족", "친구", "계좌", "보호",
        "검사", "입금", "대출", "접속", "경찰", "위험", "속지", "방지", "통장", "송금",
        "현금", "기밀", "암호", "지연", "정부", "도용"
    ];
    const WORDS_L2 = [ // 중급 (5~7자)
        "지급정지", "고객센터", "금융감독원", "112신고", "송금내역", "계좌번호", "개인정보", 
        "보안문자", "금감원", "보안카드", "공인인증", "검찰청", "경찰서", "수사관", "인출기", 
        "악성코드", "대환대출", "피해자", "가로채기", "비대면", "ARS인증", "범죄조직",
        "검거정보", "정부기관", "법원사칭", "금융사기", "명의도용", "카드번호", "비밀번호",
        "신용등급", "원격조종", "전화유도", "개인금융"
    ];
    const WORDS_L3 = [ // 고급 (8자 이상)
        "사건사고사실확인원", "채권소멸절차", "악성앱삭제", "원격조종프로그램", "파밍", "스미싱", 
        "피해구제신청", "보이스피싱신고", "전화가로채기", "개인정보유출", "정부지원대출", 
        "대포통장", "모바일청첩장", "검찰수사관사칭", "금융기관사칭", "계좌정보보호",
        "불법사금융", "국제발신전화", "개인정보보호법", "해외직구결제", "통장협박",
        "피해상담센터", "범죄피해자지원", "수사기관사칭", "금전요구"
    ];

    let lastWord = null;

    let state = {
        score: 0, level: 1, lives: 3, time: 60, running: false,
        // 초기 속도 조정 유지
        spawnInterval: 4000, 
        robotSpeed: 0.7, 
        robots: [], timerIntervalId: null, spawnTimer: null
    };
    
    //  레벨업 기준 점수 (20점당 레벨업)
    const LEVEL_UP_SCORE = 20;

    // ----------------------------------------------------------------------
    // 2. 유틸리티 및 단어 선택
    // ----------------------------------------------------------------------
    function rand(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    function pickWord() {
        let wordList = WORDS_L1;
        // 레벨별 단어 목록 적용 기준 유지
        if (state.level >= 3 && state.level <= 5) wordList = WORDS_L2;
        if (state.level > 5) wordList = WORDS_L3;
        
        let word;
        do {
            word = wordList[rand(0, wordList.length - 1)];
        } while (word === lastWord);
        lastWord = word;
        return word;
    }

    // ----------------------------------------------------------------------
    // 3. 단어 관리
    // ----------------------------------------------------------------------
    function spawnRobot() {
        if (!state.running) return;

        // 레벨별 속도 증가 강화 유지 (레벨당 0.2배 증가)
        const speedMultiplier = 1 + (state.level - 1) * 0.2; 
        const currentSpeed = state.robotSpeed * speedMultiplier;

        const word = pickWord();
        const robot = document.createElement('div');
        robot.className = 'robot level-' + state.level;
        robot.style.left = rand(5, 95) + '%';
        robot.style.top = '-80px';
        robot.dataset.word = word;
        robot.innerHTML = `<div class="text">${word}</div><div class="bar"><div class="hp"></div></div>`;
        arena.appendChild(robot);

        const life = {
            el: robot,
            y: -80,
            speed: currentSpeed + Math.random() * 0.5 * speedMultiplier,
            word
        };
        state.robots.push(life);

        if (state.robots.length > 12) {
            loseLife();
            removeRobot(state.robots[0]);
        }
    }

    function removeRobot(robotObj) {
        if (!robotObj) return;
        const el = robotObj.el || robotObj;
        if (el.classList) el.classList.add('explode');
        setTimeout(() => { try { el.el.remove(); } catch (e) { } }, 430);
        state.robots = state.robots.filter(r => r.el !== el);
    }

    function loseLife() {
        state.lives = Math.max(0, state.lives - 1);
        livesEl.textContent = state.lives;
        if (state.lives <= 0) endGame();
    }

    // ----------------------------------------------------------------------
    // 4. 게임 루프 및 타이머
    // ----------------------------------------------------------------------
    function loop() {
        if (!state.running) return;
        for (let i = state.robots.length - 1; i >= 0; i--) {
            const r = state.robots[i];
            r.y += r.speed;
            r.el.style.top = r.y + 'px';
            const hpEl = r.el.querySelector('.hp');
            
            if (hpEl) {
                // arena.clientHeight는 CSS에서 설정한 .game-area의 높이
                const maxTravel = arena.clientHeight + 80; 
                const currentTravel = r.y + 80;
                const pct = Math.max(0, 100 - (currentTravel / maxTravel) * 100);
                hpEl.style.width = pct + '%';
            }

            if (r.y > arena.clientHeight - 40) {
                removeRobot(r);
                loseLife();
            }
        }
        requestAnimationFrame(loop);
    }

    function startTimer() {
        if (state.timerIntervalId) clearInterval(state.timerIntervalId);
        state.timerIntervalId = setInterval(() => {
            if (!state.running) return;
            state.time = Math.max(0, state.time - 1);
            timerEl.textContent = state.time;
            if (state.time <= 0) endGame();
        }, 1000);
    }

    function startSpawn() {
        if (state.spawnTimer) clearInterval(state.spawnTimer);
        // 로봇 스폰 간격 레벨별 감소폭 강화 유지
        const currentInterval = Math.max(800, state.spawnInterval - (state.level - 1) * 300);
        state.spawnTimer = setInterval(spawnRobot, currentInterval);
    }

    // ----------------------------------------------------------------------
    // 5. 입력 및 점수/레벨
    // ----------------------------------------------------------------------
    function submitInput() {
        if (!state.running) return;
        const val = input.value.trim();
        if (!val) return;

        const matchIndex = state.robots.findIndex(r => r.word === val);
        if (matchIndex >= 0) {
            const matched = state.robots[matchIndex];

            // 점수 계산 (규칙 유지)
            let pts = 2;
            if (matched.word.length >= 8) {
                pts = 6;
            } else if (matched.word.length >= 5) {
                pts = 4;
            }
            
            state.score += pts;
            scoreEl.textContent = state.score;
            removeRobot(matched);

            //  레벨업 로직 수정: LEVEL_UP_SCORE를 사용하여 레벨업 기준 변경
            const nextLevelScore = state.level * LEVEL_UP_SCORE; 
            if (state.score >= nextLevelScore && state.level < 10) {
                state.level++;
                levelEl.textContent = state.level;
                arena.className = `game-area level-${state.level}`;

                state.time = 60; // 시간 재충전
                timerEl.textContent = state.time;

                startSpawn(); // 새 스폰 간격으로 타이머 재시작
            }

        } else {
            // 오타 시 패널티 (4초 감소 규칙 유지)
            state.time = Math.max(0, state.time - 4);
            timerEl.textContent = state.time;
        }

        input.value = '';
        input.focus();
    }

    // ----------------------------------------------------------------------
    // 6. 랭킹 시스템
    // ----------------------------------------------------------------------
    function getRankings() {
        try {
            const ranks = JSON.parse(localStorage.getItem('typingGameRankings')) || [];
            return ranks.sort((a, b) => b.score - a.score).slice(0, 5); 
        } catch (e) {
            console.error("Failed to load rankings:", e);
            return [];
        }
    }

    function saveRanking(score, level) {
        const ranks = getRankings();
        const newRank = { score, level, date: new Date().toLocaleString('ko-KR') };
        ranks.push(newRank);
        ranks.sort((a, b) => b.score - a.score);
        localStorage.setItem('typingGameRankings', JSON.stringify(ranks.slice(0, 5)));
    }

    function displayRankings(ranks) {
        const rankingListEl = document.getElementById('ranking-list');
        rankingListEl.innerHTML = '';
    
        // 1. 목록 헤더를 추가 
        const headerLi = document.createElement('li');
        headerLi.style.cssText = 'display:flex; justify-content:space-between; font-weight:700; color:#39b3ff; border-bottom:1px solid #333; padding-bottom:5px; margin-bottom:5px;';
        headerLi.innerHTML = `
            <span style="width:10%;">순위</span>
            <span style="width:30%; text-align:center;">닉네임</span>
            <span style="width:25%; text-align:center;">점수</span>
            <span style="width:15%; text-align:center;">레벨</span>
            <span style="width:20%; text-align:center;">날짜</span>
        `;
        rankingListEl.appendChild(headerLi);
        
        // 2. 기록이 없는 경우 메시지 출력 
        if (ranks.length === 0) {
            const noRankLi = document.createElement('li');
            noRankLi.style.cssText = 'text-align: center; justify-content: center; color: #aaa; padding: 10px 0;';
            noRankLi.innerHTML = '아직 기록이 없습니다.';
            rankingListEl.appendChild(noRankLi);
            return;
        }

        // 3. 랭킹 데이터 항목 출력
        ranks.forEach((r, index) => {
            const displayDate = r.date ? r.date : 'N/A';

            const li = document.createElement('li');
            li.style.cssText = 'display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px dashed #222;';

            // 랭킹 항목 HTML
            li.innerHTML = `
                <span style="width:10%; text-align:center;"><strong>${r.rank || (index + 1)}.</strong></span> 
                <span style="width:30%; text-align:center; color:#fff;">${r.user_id}</span>
                <span style="width:25%; text-align:center; font-weight:700;">${r.score.toLocaleString()}점</span>
                <span style="width:15%; text-align:center;">Lv.${r.level}</span>
                <span class="date" style="width:20%; text-align:center; font-size:0.8em; color:#aaa;">${displayDate}</span>
            `;
            rankingListEl.appendChild(li);
        });
    }
    
    // ----------------------------------------------------------------------
    // 7. 게임 관리 
    // ----------------------------------------------------------------------
    
    /**
 * 최종 점수를 서버(DB)에 저장하고 결과를 모달에 표시하며, 최신 랭킹을 조회합니다.
 * 이 함수는 endGame에서 호출됩니다.
 * @param {number} finalScore - 최종 점수
 * @param {number} finalLevel - 최종 레벨
 */
function saveGameResult(finalScore, finalLevel) {
    const resultModal = document.querySelector('.result-modal');
    const rankingList = document.getElementById('ranking-list');
    
    // 1. 모달의 기본 정보를 '게임 종료' 모드로 설정
    modalTitleEl.textContent = '게임 종료!';
    
    // 최종 점수/레벨 영역 표시 (openRankingModal에서 숨겼을 수 있으므로)
    scoreDisplayEl.style.display = 'block'; 
    levelDisplayEl.style.display = 'block'; 

    finalScoreEl.textContent = finalScore.toLocaleString(); // 점수 표시
    finalLevelEl.textContent = finalLevel; // 레벨 표시
    
    rankingHeaderEl.style.display = 'block';
    rankingHeaderEl.textContent = '랭킹'; // 게임 종료 모달 제목

    // 기존 게임 결과 메시지 제거
    const existingMessageEl = resultModal.querySelector('.result-message');
    if (existingMessageEl) existingMessageEl.remove();

    // 랭킹 목록 초기화 및 로딩 메시지 표시
    rankingList.innerHTML = '<li style="text-align:center; color:#ccc; padding:10px;">결과 저장 및 랭킹 정보를 불러오는 중...</li>';
    resultModal.style.display = 'flex'; // 모달 먼저 표시

    // 2. 점수 저장 및 랭킹 조회 비동기 처리
    const saveUrl = 'php/save_ranking_process.php'; //  점수 저장 PHP 파일 경로
    
    // 저장 메시지를 모달에 표시하기 위한 요소 생성
    const resultMessageEl = document.createElement('p');
    resultMessageEl.classList.add('result-message');
    resultMessageEl.style.cssText = 'font-size: 1.2em; margin-bottom: 10px; font-weight: 600;';
    
    // 최종 점수/레벨 표시 요소 뒤에 삽입
    levelDisplayEl.after(resultMessageEl);

    fetch(saveUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `score=${finalScore}&level=${finalLevel}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // 저장 성공 메시지 표시
            resultMessageEl.style.color = data.is_new_record ? '#00e676' : '#fff';
            resultMessageEl.innerHTML = data.message || "점수가 성공적으로 저장되었습니다.";
            
            // 랭킹 조회 시작
            return fetch('php/get_rankings.php'); // 랭킹을 다시 불러옴
        } else {
            // 저장 실패 메시지 표시
            resultMessageEl.style.color = '#ff5c5c';
            resultMessageEl.innerHTML = data.message || "점수 저장 실패: 로그인 상태를 확인하세요.";
            
            // 랭킹 조회 시작 (저장만 실패하고 조회는 시도)
            return fetch('php/get_rankings.php');
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            displayRankings(data.data); // 랭킹 표시
        } else {
            rankingList.innerHTML = `<li style="color:#ff5c5c; padding:10px; text-align:center;">랭킹 조회 실패: ${data.message || '데이터를 불러올 수 없습니다.'}</li>`;
        }
    })
    .catch(error => {
        console.error('게임 결과 처리 중 오류 발생:', error);
        resultMessageEl.style.color = '#ff5c5c';
        resultMessageEl.innerHTML = "서버 통신 오류가 발생했습니다.";
        rankingList.innerHTML = '<li style="color:#ff5c5c; padding:10px; text-align:center;"> 서버 통신 오류: 랭킹을 불러올 수 없습니다.</li>';
    });
}
    
    function openRankingModal() {
    const resultModal = document.querySelector('.result-modal');
    const rankingList = document.getElementById('ranking-list');
    
    // 1. 모달 제목 변경 및 최종 점수/레벨 영역 숨기기
    modalTitleEl.textContent = ' 역대 최고 점수 Top 5';
    
    // 게임 결과와 랭킹 보기를 구분하기 위해 최종 점수/레벨 표시를 숨깁니다.
    resultModal.querySelector('p:nth-of-type(1)').style.display = 'none'; // 최종 점수
    resultModal.querySelector('p:nth-of-type(2)').style.display = 'none'; // 달성 레벨
    
    // '역대 최고 점수' 헤더를 다시 보이도록 설정
    resultModal.querySelector('h4').style.display = 'block';

    // 기존 게임 결과 메시지 제거
    const resultMessageEl = resultModal.querySelector('.result-message');
    if (resultMessageEl) resultMessageEl.remove();


    // 2. 랭킹 데이터 로딩 시작
    rankingList.innerHTML = '<li style="text-align:center; color:#ccc; padding:10px;">랭킹 정보를 불러오는 중...</li>';

    fetch('php/get_rankings.php')
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            displayRankings(data.data); //  수정된 displayRankings 호출
        } else {
            rankingList.innerHTML = `<li style="color:#ff5c5c; padding:10px; text-align:center;">랭킹 조회 실패: ${data.message || '데이터를 불러올 수 없습니다.'}</li>`;
        }
    })
    .catch(error => {
        console.error('랭킹 조회 중 오류 발생:', error);
        rankingList.innerHTML = '<li style="color:#ff5c5c; padding:10px; text-align:center;"> 서버 통신 오류: 랭킹을 불러올 수 없습니다.</li>';
    })
    .finally(() => {
        // 랭킹 모달 표시
        resultModal.style.display = 'flex';
    });
}
    
    function startTypingGame() {
        startScreen.style.display = 'none';
        gameContent.style.display = 'block';
        startBtn.focus();
    }


    function startGame() {
        if (state.running) return;
        resetGame(false); 

        // 카운트다운 시작
        let count = 3;
        const currentCountdownEl = document.getElementById('countdown');
        currentCountdownEl.textContent = count;
        currentCountdownEl.style.display = 'flex';
        
        const countdownTimer = setInterval(() => {
            count--;
            if (count > 0) {
                currentCountdownEl.textContent = count;
            } else if (count === 0) {
                currentCountdownEl.textContent = 'GO!';
            } else {
                clearInterval(countdownTimer);
                currentCountdownEl.style.display = 'none';

                state.running = true;
                input.disabled = false;
                submitBtn.disabled = false;
                startTimer();
                startSpawn();
                requestAnimationFrame(loop);
                input.focus();
                startBtn.disabled = true;
                rankViewBtn.disabled = true; 
                infoBtn.disabled = true;
            }
        }, 1000);
    }

    function resetGame(forceStartScreen = true) {
        if (state.timerIntervalId) clearInterval(state.timerIntervalId);
        if (state.spawnTimer) clearInterval(state.spawnTimer);
        state.running = false;
        state.robots.forEach(r => { try { r.el.remove(); } catch (e) { } });
        
        state.robots = [];
        state.score = 0; state.level = 1; state.lives = 3; state.time = 60;
        // 초기 값으로 재설정
        state.spawnInterval = 4000; state.robotSpeed = 1.0; 

        arena.className = 'game-area level-1';
        arena.innerHTML = '<div id="countdown" class="countdown">3</div>'; 

        scoreEl.textContent = state.score;
        levelEl.textContent = state.level;
        livesEl.textContent = state.lives;
        timerEl.textContent = state.time;
        input.value = '';
        input.disabled = true;
        submitBtn.disabled = true;
        
        if (forceStartScreen) {
            gameContent.style.display = 'none';
            startScreen.style.display = 'flex';
        } else {
            gameContent.style.display = 'block';
            startScreen.style.display = 'none';
        }
        
        startBtn.disabled = false;
        rankViewBtn.disabled = false; 
        infoBtn.disabled = false;
        resultModal.style.display = 'none'; 
    }

    function endGame() {
    state.running = false;
    if (state.timerIntervalId) clearInterval(state.timerIntervalId);
    if (state.spawnTimer) clearInterval(state.spawnTimer);
    
    saveGameResult(state.score, state.level); 

    input.disabled = true;
    submitBtn.disabled = true;
    startBtn.disabled = false;
    rankViewBtn.disabled = false;
    infoBtn.disabled = false;
}

    // ----------------------------------------------------------------------
    // 8. 이벤트 리스너
    // ----------------------------------------------------------------------
    
    //  시작 화면 버튼 이벤트
    startGameBtn.addEventListener('click', startTypingGame); 
    infoBtnStart.addEventListener('click', () => { 
        infoModal.style.display = 'flex';
    });
    rankViewBtnStart.addEventListener('click', openRankingModal); 


    //  게임 화면 버튼 이벤트
    startBtn.addEventListener('click', startGame); 
    resetBtn.addEventListener('click', () => resetGame(true)); 
    submitBtn.addEventListener('click', submitInput);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') submitInput();
    });
    
    // 모달 버튼 리스너
    infoBtn.addEventListener('click', () => { 
        infoModal.style.display = 'flex';
    });
    rankViewBtn.addEventListener('click', openRankingModal); 

    infoModalCloseBtn.addEventListener('click', () => { 
        infoModal.style.display = 'none';
    });

    modalRestartBtn.addEventListener('click', () => {
        resultModal.style.display = 'none';
        startGame(); 
    });
    
    modalCloseBtn.addEventListener('click', () => {
        if (modalTitleEl.textContent.includes('게임 종료')) {
            resultModal.style.display = 'none';
            resetGame(true); 
        } else {
            resultModal.style.display = 'none'; 
        }
    });

    //  초기화: 페이지 로드 시 시작 화면만 표시
    gameContent.style.display = 'none';
    startScreen.style.display = 'flex'; 
    
})();