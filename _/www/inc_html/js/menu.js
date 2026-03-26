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