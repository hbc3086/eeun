<footer id="footer">
    <div class="inner">
        <div class="ft_1">
            <ul class="link">
                <li>
                    <a href="sub7_1.html">이용약관 & 환불정책</a></li>
                <li>
                    <a href="sub7_2.html">개인정보취급방침</a></li>
            </ul>
            <div class="sns">
                <ul>
                    <li><a href="https://www.linkedin.com/company/eeunspeechlab" target="_blank">링크드인</a></li>
                    <li><a href="https://www.instagram.com/eeun_speechlab" target="_blank">인스타그램</a></li>
                    <li><a href="https://www.youtube.com/@이은스피치랩" target="_blank">유튜브</a></li>
                </ul>
            </div>
        </div>
        <div class="ft_2">
            <div class="left">
                <strong>(주)이은커뮤니케이션</strong>
                <p>
                    대표 : 이은선
                    <br>
                    본사 : 서울특별시 서대문구 서소문로 27, 2층 224,225호(충정로3가, 충정리시온)
                    <br>
                    사업자등록번호 : 197-88-00578
                    <br>
                    Email. : contact@eeunspeechlab.com
                </p>
            </div>
            <div class="right">
                <strong>02-720-5805</strong>
                <p>평일 AM 10:00 ~ PM 7:00</p>
            </div>
            <div class="bottom">
                <p>Copyright@2022. E-EUN Connecting Communication. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>


<script>
    $(document).ready(function(){
    $('.slider').slick({
        autoplay: true,
        autoplaySpeed: 5000,
        dots: true,
        arrows: false,
        slidesToShow: 3,
    });
});


$(function() {
    var $list  = $('#kwicks-panel');
    var $items = $list.children('li');

    // Kwicks 초기화
    $list.kwicks({
        isVertical   : false,
        sticky       : true,   // 항상 하나는 열린 상태 유지
        defaultKwick : 0,      // 0번(index) => panel-1이 처음에 열린 상태
        spacing      : 0,
        duration     : 400,
        // max / min은 전체 너비에 맞춰서 조정
        // 전체 ul 너비를 1407px 정도로 잡으면
        // max:747, min:220 조합도 가능 (컨테이너/초기 width 맞춰서 튜닝)
        max          : 747
        // min을 쓰고 싶으면 max 대신 min: 220으로 넣고,
        // ul/li 초기 width를 평균값으로 맞추는 방식도 가능
    });

    // 클래스(on/off) 토글 – 스타일 전환 담당
    function setActive($li) {
        $items.removeClass('on').addClass('off');
        $li.removeClass('off').addClass('on');
    }

    // 초기 상태: panel-1 활성
    setActive($('#panel-1'));

    // hover 시 해당 패널을 on 상태로
    $items.on('mouseenter', function() {
        setActive($(this));
        // 너비 애니메이션은 Kwicks가 처리
    });
});

document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.header');
  if (!header) return;

  const threshold = 90;

  function toggleHeaderStyle() {
    if (window.scrollY >= threshold) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  }

  toggleHeaderStyle();
  window.addEventListener('scroll', toggleHeaderStyle, { passive: true });
});



$(document).ready(function() {
    // 클래스가 "scroll_on"인 모든 요소를 선택합니다.
    const $counters = $(".scroll_on");
    
    // 노출 비율(%)과 애니메이션 반복 여부(true/false)를 설정합니다.
    const exposurePercentage = 50; // ex) 스크롤 했을 때 $counters 컨텐츠가 화면에 100% 노출되면 숫자가 올라갑니다.
    const loop = false; // 애니메이션 반복 여부를 설정합니다. (true로 설정할 경우, 요소가 화면에서 사라질 때 다시 숨겨집니다.)

    // 윈도우의 스크롤 이벤트를 모니터링합니다.
    $(window).on('scroll', function() {
        // 각 "scroll_on" 클래스를 가진 요소에 대해 반복합니다.
        $counters.each(function() {
            const $el = $(this);
    
            // 요소의 위치 정보를 가져옵니다.
            const rect = $el[0].getBoundingClientRect();
            const winHeight = window.innerHeight; // 현재 브라우저 창의 높이
            const contentHeight = rect.bottom - rect.top; // 요소의 높이
            
            // 요소가 화면에 특정 비율만큼 노출될 때 처리합니다.
            if (rect.top <= winHeight - (contentHeight * exposurePercentage / 100) && rect.bottom >= (contentHeight * exposurePercentage / 100)) {
                $el.addClass('active');
            }
            // 요소가 화면에서 완전히 사라졌을 때 처리합니다.
            if (loop && (rect.bottom <= 0 || rect.top >= window.innerHeight)) {
                $el.removeClass('active');
            }
        });
    }).scroll();
});


$(document).ready(function(){
    $("#sub .faq .container .inner .content-box .box .question").click(function(){
        var $answer = $(this).next(".answer");

        // 다른 답변 닫기 (아코디언 기능)
        // if(!$answer.is(":visible")) {
        //     $(".faq #section1 .content-box .box .answer").slideUp(300);
        //     $(".faq #section1 .content-box .box .question").removeClass("active");
        // }

        // 선택한 답변 열고 아이콘 회전
        $(this).toggleClass("active");
        $answer.stop().slideToggle(300);
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.querySelector('.menu a'); // .menu의 자식 a 요소 선택
    const sidePanel = document.getElementById('side-panel');
    const closeButton = document.getElementById('close-btn');

    // Menu button 클릭 시 side-panel 보이기
    menuButton.addEventListener('click', function(event) {
        event.preventDefault(); // 기본 링크 클릭 동작 방지
        sidePanel.style.left = "0";
    });

    // Close button 클릭 시 side-panel 숨기기
    closeButton.addEventListener('click', function() {
        sidePanel.style.left = "-100%";
    });
});

const lis = document.querySelectorAll('.category ul li');
    const contents = document.querySelectorAll('.content');


    // 각 li를 클릭했을 때 동작
    lis.forEach((li, index) => {
        li.addEventListener('click', () => {
            // 선택한 li와 연결된 content를 표시
            showContent(index);
            // 클릭한 상태를 localStorage에 저장
            localStorage.setItem('activeIndex', index);
        });
    });

    // content를 표시하는 함수
    function showContent(index) {
        // 모든 li에서 active 클래스 제거
        lis.forEach((el) => el.classList.remove('active'));
        // 클릭한 li에 active 클래스 추가
        lis[index].classList.add('active');
        
        // 모든 content 숨기기
        contents.forEach((content) => content.style.display = 'none');
        // 해당 index의 content를 표시
        contents[index].style.display = 'block';
    }

    $(document).ready(function () {
    $(".side-panel > ul > li > a").on("click", function (e) {
        e.preventDefault();

        // 현재 클릭한 메뉴 활성화
        $(".side-panel > ul > li > a").removeClass("active");
        $(this).addClass("active");

        // 하위 메뉴 토글
        let submenu = $(this).next("ul");
        $(".side-panel > ul > li > ul").not(submenu).slideUp(400);
        submenu.stop(true, true).slideToggle(400);
    });
});

</script>