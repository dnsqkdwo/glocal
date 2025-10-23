// script.js (메인 페이지)

$(document).ready(function() {
    // ------------------------------------------
    // 1. 전역변수 설정
    // ------------------------------------------
    var mHtml = $("html, body");
    var totalPage = 5;
    var page = 1; // 현재 페이지 번호 (기본 1)

    // Section 2 애니메이션 요소
    const $boxes = $(".section2_boxes .animated-box");
    const $texts = $(".section2_text .animated-text");
    const $section2BoxesContainer = $(".section2_boxes"); 
    const $hoverText = $(".section2_text .hover-text");  

    $section2BoxesContainer.on({
    // 마우스가 박스 위로 올라왔을 때
    mouseenter: function() {
        // 기존 텍스트 및 클래스를 제거하여 초기화
        $hoverText.empty().removeClass('active');
        $section2BoxesContainer.removeClass('hovered');

        // 새로운 호버 상태 적용
        const hoverMessage = $(this).data('text');
        
        // HTML 삽입 및 활성화
        $hoverText.html(hoverMessage).addClass('active');
        $section2BoxesContainer.addClass('hovered');
    },
        
    // 마우스가 박스에서 벗어났을 때 
        mouseleave: function() {
            // 호버 아웃 시 즉시 클래스 제거 및 텍스트 비우기
            $hoverText.removeClass('active');
            $section2BoxesContainer.removeClass('hovered');
            $hoverText.empty(); 
        }
    }, ".animated-box"); 

    // Section 2 애니메이션 초기화 함수
    function resetSection2Animation() {
        $boxes.removeClass("active");
        $texts.removeClass("active");
        
        // 섹션 2를 벗어날 때 혹시 남아있을 수 있는 호버 클래스 제거
        $section2BoxesContainer.removeClass('hovered');
        $hoverText.removeClass('active').empty();
    }
    
    // Section 3 애니메이션 요소
    const $section3 = $(".section3"); 
    
    // ------------------------------------------
    // 2. 헬퍼 및 애니메이션 함수 (메인 전용)
    // ------------------------------------------
    
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    };

    function checkAndStartSectionAnimation(currentPage) {
        // --- Section 2 로직 ---
        if (currentPage === 2) {
            startSection2Animation();
        } else {
            resetSection2Animation();
        }
        // --- Section 3 로직 ---
        if (currentPage === 3) {
            $section3.addClass("active");
        } else {
            $section3.removeClass("active");
        }
    }
    
    function startSection2Animation() {
        if ($boxes.first().hasClass("active")) return; 

        $boxes.each(function(index) {
            setTimeout(() => {
                $(this).addClass("active"); 
            }, 400 + index * 200);
        });

        $texts.each(function(index) {
            setTimeout(() => {
                $(this).addClass("active"); 
            }, 750 + index * 150);
        });
    }

    function resetSection2Animation() {
        $boxes.removeClass("active");
        $texts.removeClass("active");
    }
    
    // ------------------------------------------
    // 3. 페이지 초기화 및 스크롤 함수 (메인 전용)
    // ------------------------------------------

    function initializePage() {
        const scrollParam = getUrlParameter('scroll'); 
        let startPage = 1;

        // URL 파라미터 처리 (서브페이지에서 온 경우)
        if (scrollParam === 'home') {
            startPage = 1;
            // URL 파라미터 제거
            history.replaceState(null, '', location.pathname + location.hash);
            localStorage.removeItem('currentPage');
        } else if (scrollParam) {
            const targetPage = parseInt(scrollParam);
            if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPage) {
                startPage = targetPage;
            }
            // URL 파라미터 제거
            history.replaceState(null, '', location.pathname + location.hash);
            localStorage.removeItem('currentPage');
        } else {
            // 로컬 스토리지 확인하여 페이지 유지
            const storedPage = localStorage.getItem('currentPage');
            if (storedPage && !isNaN(storedPage) && storedPage >= 1 && storedPage <= totalPage) {
                startPage = parseInt(storedPage);
            }
        }
        
        page = startPage;
        var posTop = (page - 1) * $(window).height();
        
        // 초기 위치 설정 (즉시 이동)
        mHtml.scrollTop(posTop);

        // 업데이트 함수 호출
        updateHeaderColor();
        updateSectionIconVisibility(); 
        checkAndStartSectionAnimation(page);
    }
    
    // 페이지 스크롤 처리 함수
    function setupFullPageScroll() {
        $(window).on("wheel", function(e){

            if (e.ctrlKey) return;
            if(mHtml.is(":animated")) return;

            let newPage = page;
            if(e.originalEvent.deltaY > 0){ // 아래로 스크롤
                if(page >= totalPage) return;
                newPage++;
            } else if(e.originalEvent.deltaY < 0){ // 위로 스크롤
                if(page <= 1) return;
                newPage--;
            }

            if (newPage !== page) {
                page = newPage;
                localStorage.setItem('currentPage', page);
                
                updateHeaderColor();
                updateSectionIconVisibility(); 
                checkAndStartSectionAnimation(page);
                
                var posTop = Math.round((page - 1) * $(window).height());
                
                mHtml.animate({scrollTop: posTop}, 500);
            }
        });

        // 창 크기 변경 시 위치 유지
        $(window).on("resize", function(){
            var posTop = (page - 1) * $(window).height();
            mHtml.scrollTop(posTop);
        });
    }

    // section_icon 클릭 시 다음 페이지로 이동 함수
    function setupSectionIconScroll() {
        $(".section_icon").on("click", function(e) {
            e.preventDefault();
            
            if (mHtml.is(":animated")) return; 

            if (page < totalPage) {
                
                page++; 
                localStorage.setItem('currentPage', page);

                updateHeaderColor();
                updateSectionIconVisibility(); 
                checkAndStartSectionAnimation(page); 

                var posTop = Math.round((page - 1) * $(window).height());
                
                mHtml.animate({scrollTop: posTop}, 500);
            }
        });
    }
    
    // ------------------------------------------
    // 4. 링크 핸들러 함수 (메인/서브 이동 처리)
    // ------------------------------------------

    // 홈/로고 클릭 시 첫 페이지 이동 함수 (헤더 색상 즉시 업데이트)
    function setupHomeLinkHandlers() {
        $(".logo-link").on("click", function(e) {
            const href = $(this).attr('href');
            
            // 1. 현재 페이지 내부에서 홈(#), index.php, index.php?scroll=home을 클릭한 경우
            if (href === '#' || href === 'index.php' || !href.includes('?') || href.includes('?scroll=home')) { 
                e.preventDefault(); // 페이지 이동 막기
                
                if(mHtml.is(":animated")) return;

                page = 1;
                localStorage.removeItem('currentPage');
                
                // 애니메이션 시작 직전에 색상 업데이트를 호출합니다.
                updateHeaderColor(); 
                updateSectionIconVisibility(); 
                checkAndStartSectionAnimation(page);
                
                mHtml.animate({scrollTop: 0}, 500); // 부드러운 스크롤 실행
            } 
        });
    }

    // 특정 섹션 이동 핸들러 (헤더 색상 즉시 업데이트)
    function setupSectionLinkHandlers() {
        $(".scroll-to-section").on("click", function(e) {
            const href = $(this).attr('href');
            
            // 1. #sectionN 형태 (현재 페이지 내부에서 섹션 이동)
            if (href.startsWith('#')) {
                e.preventDefault();
                if (mHtml.is(":animated")) return;

                const targetPage = 4; // #section4로 고정된 값 가정
                if (page === targetPage) return; 
                
                page = targetPage;
                localStorage.setItem('currentPage', page);
                
                var posTop = Math.round((page - 1) * $(window).height());
                
                // 애니메이션 시작 직전에 색상 업데이트를 호출합니다.
                updateHeaderColor(); 
                updateSectionIconVisibility(); 
                checkAndStartSectionAnimation(page);

                mHtml.animate({scrollTop: posTop}, 500);
            
            // 2. index.php?scroll=N 형태로 클릭 시 (체험해보기 버튼 로직)
            } else if (href.includes('index.php?scroll=')) {
                
                if (location.pathname.endsWith('/index.php') || location.pathname.endsWith('/')) {
                       e.preventDefault();

                       if (mHtml.is(":animated")) return;

                       const targetPage = parseInt(href.split('scroll=')[1]);

                       if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPage) {
                            if (page === targetPage) return;
                            
                            page = targetPage;
                            localStorage.setItem('currentPage', page);

                            var posTop = Math.round((page - 1) * $(window).height());
                            
                            // 애니메이션 시작 직전에 색상 업데이트를 호출합니다.
                            updateHeaderColor(); 
                            updateSectionIconVisibility(); 
                            checkAndStartSectionAnimation(page);

                            mHtml.animate({scrollTop: posTop}, 500);
                        }

                } else {
                    return;
                }
            }
        });
    }

    // ------------------------------------------
    // 5. 로그인 모달 및 쿠키 함수 (공통)
    // ------------------------------------------
    
    // 쿠키 설정 함수
    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    // 쿠키 가져오는 함수
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for(var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
    
    function handleAuthAjaxError(jqXHR, actionUrl) {
        // HTTP 상태 코드와 경로를 명확히 출력
        let errorMessage = "서버 통신 오류가 발생했습니다. ";
        
        // 추가: 오류가 발생한 경로 명시
        errorMessage += "(경로 확인: " + actionUrl + ")";
        
        console.log("--- AJAX 통신 오류 상세 ---");
        console.log("HTTP 상태 코드:", jqXHR.status);
        console.log("URL:", actionUrl);
        console.log("서버 응답:", jqXHR.responseText ? jqXHR.responseText.substring(0, 500) : "(응답 없음)");
        
        
        if (jqXHR.status === 0) {
            errorMessage = "서버에 연결할 수 없습니다. 서버가 실행 중인지, URL이 올바른지 확인하세요. " + errorMessage;
        } else if (jqXHR.status === 404) {
            errorMessage = "요청한 파일을 찾을 수 없습니다. " + errorMessage; // 404 Not Found
        } else if (jqXHR.status === 500) {
            errorMessage = "서버 내부 오류가 발생했습니다. (PHP 스크립트 문법/DB 연결 오류 등) " + errorMessage; // 500 Internal Server Error
        } else if (jqXHR.status === 200 && jqXHR.responseText && !jqXHR.responseText.trim().startsWith('{')) {
            // JSON 파싱 에러(parse error)지만, 서버가 200 OK를 반환한 경우 (PHP 공백/Echo 오류 가능성)
            errorMessage = "서버 응답 형식 오류 (JSON 아님). PHP 파일에 불필요한 공백이나 출력이 없는지 확인하세요. " + errorMessage;
        } else if (jqXHR.statusText === "parsererror") {
            errorMessage = "서버 응답을 처리하는 중 오류 발생 (JSON 파싱 실패). " + errorMessage;
        }
        
        // 최종 에러 메시지 사용자에게 알림
        alert(errorMessage);
    }
    
    function setupAuthModal() {
        function openAuthModal(tabName) {
            $(".auth-modal").fadeIn(150);
            $(".tab-link").removeClass("active");
            $(".tab-content").removeClass("active");

            if (tabName !== "forgot") {
                $(".tab-link[data-tab='" + tabName + "']").addClass("active");
            }

            $("#" + tabName).addClass("active");
            
            if (tabName === "login") {
                const savedId = getCookie('saved_id');
                if (savedId) {
                    $("#login-id").val(savedId);
                    $("#remember").prop('checked', true);
                } else {
                    $("#remember").prop('checked', false);
                }
            }
        }

        $(".login-open").on("click", function(e){
            e.preventDefault();
            openAuthModal("login");
        });
        $(".join-btn").not('.logout-btn').on("click", function(e){
            e.preventDefault();
            openAuthModal("join");
        });

        $(".logout-btn").on("click", function(e) {
            e.preventDefault();
            if (!confirm("로그아웃 하시겠습니까?")) return;
            
            $.ajax({
                type: "POST",
                url: "php/logout_process.php",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload(); // 성공 시 새로고침하여 헤더 상태 갱신
                    } else {
                        alert("로그아웃 실패: " + response.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) { 
                    handleAuthAjaxError(jqXHR, "php/logout_process.php");
                }
            });
        });

        $(".tab-link").on("click", function(){
            var tab = $(this).data("tab");
            $(".tab-link").removeClass("active").filter(this).addClass("active");
            $(".tab-content").removeClass("active");
            $("#" + tab).addClass("active");
        });
        $(document).on("click", ".forgot", function(e){
            e.preventDefault();
            var targetTab = $(this).data("tab");
            if (targetTab) {
                openAuthModal(targetTab); 
            }
        });

        $(".close-modal").on("click", function(){
            $(".auth-modal").fadeOut(150);
        });

        $(document).on("click", ".toggle-password", function(e){
            e.preventDefault();
            var $icon = $(this);
            var targetId = $icon.data("target");
            var $input = $("#" + targetId);

            if ($input.attr("type") === "password") {
                $input.attr("type", "text");
                $icon.removeClass("fa-eye-slash").addClass("fa-eye");
            } else {
                $input.attr("type", "password");
                $icon.removeClass("fa-eye").addClass("fa-eye-slash");
            }
        });

        $(document).on("submit", "#login-form, #join-form, #forgot-form", function(e){
            e.preventDefault();

            var $form = $(this);
            var formData = $form.serialize(); 
            var actionUrl = $form.attr('action');
            var inputId = $("#login-id").val();

            $.ajax({
                type: "POST",
                url: actionUrl,
                data: formData,
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        
                        if (actionUrl.includes('login_process.php')) {
                            if ($('#remember').is(':checked')) {
                                setCookie('saved_id', inputId, 30);
                            } else {
                                setCookie('saved_id', '', -1); 
                            }
                            $(".auth-modal").fadeOut(150);
                            location.reload(); // 로그인 성공 시 새로고침하여 헤더 상태 갱신
                        } 
                        else if (actionUrl.includes('join_process.php')) {
                            // 회원가입 성공 시 로그인 탭으로 이동
                            openAuthModal('login');
                        } 
                        else {
                            // 비밀번호 찾기 등 기타 성공 시 로그인 탭으로 이동
                            openAuthModal('login'); 
                        }

                    } else {
                        alert("처리 실패: " + response.message);
                    }
                },
                error: function(jqXHR) {
                    handleAuthAjaxError(jqXHR, actionUrl);
                }
            });
        });
    }

    // ------------------------------------------
    // 6. 기타 함수 (메인 전용)
    // ------------------------------------------
    
    // 헤더 색상 업데이트 함수
    function updateHeaderColor() {
        const header = document.getElementById('header');
        if (page == 5) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    // 섹션 아이콘 표시/숨김 함수
    function updateSectionIconVisibility() {
        if (page >= totalPage) {
            $(".section_icon").fadeOut(200); 
        } else {
            $(".section_icon").fadeIn(200);
        }
    }
    
    // 게임 슬라이드 초기화 함수
    function initializeSection4Slider() {
        var slides = $(".slide");
        var currentIndex = 0;

        var dotsContainer = $(".slider-dots");
        if (dotsContainer.length === 0) return; // 섹션 4가 없는 경우 건너뛰기
        
        dotsContainer.empty();

        slides.each(function(index) {
            dotsContainer.append("<button data-index='"+index+"'></button>");
        });
        var dots = $(".slider-dots button");
        dots.eq(0).addClass("active");

        function showSlide(index) {
            slides.removeClass("active").eq(index).addClass("active");
            dots.removeClass("active").eq(index).addClass("active"); 
        }

        $("#next_slide").on("click", function() {
            currentIndex++;
            if(currentIndex >= slides.length) currentIndex = 0;
            showSlide(currentIndex);
        });
        $("#prev_slide").on("click", function() {
            currentIndex--;
            if(currentIndex < 0) currentIndex = slides.length - 1;
            showSlide(currentIndex);
        });
        dots.on("click", function() {
            var index = $(this).data("index");
            currentIndex = index;
            showSlide(index);
        });
    }
    
    // ------------------------------------------
    // 7. 초기화 및 이벤트 등록
    // ------------------------------------------
    initializePage();
    setupFullPageScroll();
    setupHomeLinkHandlers();
    setupSectionIconScroll();
    initializeSection4Slider();
    setupAuthModal();
    setupSectionLinkHandlers(); 
});