// sub_script.js (서브 페이지)

$(document).ready(function() {
    
    const header = document.getElementById('header');
    
    // ------------------------------------------
    // 1. 스크롤 및 애니메이션 로직
    // ------------------------------------------

    function updateOnScroll() {
    const header = document.getElementById('header');
    if (!header) return;

    // 현재 스크롤 위치가 0px (최상단)인지 확인
    const isAtTop = window.scrollY === 0;

    if (isAtTop) {
        // 스크롤이 최상단일 때만 'scrolled' 클래스 제거
        header.classList.remove('scrolled');
    } else {
        // 스크롤이 조금이라도 내려갔으면 'scrolled' 클래스 추가/유지
        header.classList.add('scrolled');
    }
}

    // ------------------------------------------
    // 2. 헬퍼 함수 (쿠키)
    // ------------------------------------------
    
    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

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
        let errorMessage = "서버 통신 오류가 발생했습니다. ";
        console.error("통신 오류 상세:", jqXHR.responseText);
        
        if (jqXHR.status === 404) {
             errorMessage += "\n(오류: 서버 경로 '" + actionUrl + "'를 찾을 수 없습니다.)";
        } else if (jqXHR.status === 200 && jqXHR.responseText && !jqXHR.responseText.trim().startsWith('{')) {
            // JSON 파싱 에러지만, 서버가 200 OK를 반환한 경우 (PHP 공백/Echo 오류 가능성)
            errorMessage += "\n(오류: 서버 응답이 JSON 형식이 아닙니다. PHP 파일에 불필요한 공백이나 출력이 없는지 확인하세요.)";
            console.error("서버 응답 시작 부분:", jqXHR.responseText.substring(0, 100) + "...");
        } else {
            errorMessage += "(HTTP 상태: " + jqXHR.status + ")";
        }
        alert(errorMessage);
    }
    
    // ------------------------------------------
    // 3. 링크 핸들러 함수
    // ------------------------------------------

    function setupHomeLinkHandlers() {
        $("#fam").on("change", function() {
            if (this.value) { 
                window.open(this.value, '_blank'); 
            }
        });
        
        $(".logo-link").on("click", function(e) {
            const href = $(this).attr('href');
            // 메인 페이지로 이동 시 로컬 스토리지에 저장된 페이지 번호 제거
            if (href.includes('index.php')) {
                localStorage.removeItem('currentPage');
            }
        });
    }

    // ------------------------------------------
    // 4. 인증 모달 함수 (로그인/회원가입)
    // ------------------------------------------
    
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
                url: "php/logout_process.php", // 실제 로그아웃 처리 파일 경로
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload(); // 성공 시 새로고침하여 헤더 상태 갱신
                    } else {
                        alert("로그아웃 실패: " + response.message);
                    }
                },
                error: function(jqXHR) { 
                    handleAuthAjaxError(jqXHR, "php/logout_process.php");
                }
            });
        });

        $(".auth-modal .tab-link").on("click", function(){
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

        $(".auth-modal .close-modal").on("click", function(){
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
                        } else if (actionUrl.includes('join_process.php')) {
                            openAuthModal('login'); // 회원가입 성공 시 로그인 탭으로 이동
                        } else {
                            openAuthModal('login'); // 기타 성공 시 로그인 탭으로 이동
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
    // 5. 글쓰기 모달 함수 (게시판 기능)
    // ------------------------------------------

    function setupWriteModal() {
    // 모달 클래스는 .write-modal을 사용하는 것으로 가정합니다.
    const $writeModal = $(".write-modal"); 

    // 수정: notice.php에서 로그인 시 설정한 ID(#write-post-open)를 사용하여 연결합니다.
    $(".write-post-btn").on("click", function() { 
        $writeModal.fadeIn(150);
        $("#write-form")[0].reset(); 
    });

    // 닫기 버튼 이벤트 (이전과 동일)
    $writeModal.find(".close-modal").on("click", function() {
        $writeModal.fadeOut(150);
    });
        
        // 글쓰기 폼 제출 AJAX 처리
        $(document).on("submit", "#write-form", function(e) {
            e.preventDefault();

            const $form = $(this);
            const actionUrl = $form.attr('action');
            const formData = new FormData(this); 

            $.ajax({
                type: "POST",
                url: actionUrl,
                data: formData,
                dataType: "json",
                processData: false, 
                contentType: false, 
                
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $writeModal.fadeOut(150);
                        location.reload(); // 게시판 목록 갱신을 위해 새로고침
                    } else {
                        alert("글쓰기 실패: " + response.message);
                    }
                },
                error: function(jqXHR) {
                    console.error("Write Post Error:", jqXHR.responseText);
                    alert("서버 통신 오류가 발생했습니다. 경로와 권한을 확인하세요.");
                }
            });
        });
    }

    // ------------------------------------------
    // 6. 초기화 및 이벤트 등록
    // ------------------------------------------
    
    $(window).on('scroll', updateOnScroll);
    $(window).on('resize', updateOnScroll);
    
    updateOnScroll(); 
    setupAuthModal();
    setupHomeLinkHandlers();
    setupWriteModal(); 
});