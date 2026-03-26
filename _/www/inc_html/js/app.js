$(document).ready(function() {
    $('#kwicks').kwicks({
        sticky: true,
        defaultKwick: 0,
        event: 'mouseenter',
        duration: 500
    });

    var heroSwiper = new Swiper('.heroSwiper', {
        slidesPerView: 1,
        spaceBetween: 0,
        loop: true,
        speed: 800,
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        // autoplay: {
        //     delay: 5000,
        //     disableOnInteraction: false,
        // },
        pagination: {
            el: '.heroSwiper .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.heroSwiper .swiper-button-next',
            prevEl: '.heroSwiper .swiper-button-prev',
        },
    });

    var newsSwiper = new Swiper('.newsSwiper', {
        slidesPerView: 'auto',
        spaceBetween: 20,
        grabCursor: true,
        loop: true,
        navigation: {
            nextEl: '.swiper-next',
            prevEl: '.swiper-prev',
        },
        breakpoints: {
            320: {
                spaceBetween: 15
            },
            768: {
                spaceBetween: 20
            },
            1024: {
                spaceBetween: 42
            }
        }
    });

    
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


