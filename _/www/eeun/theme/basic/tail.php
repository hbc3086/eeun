<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>


    </div>
</div>
</div>
<footer id="footer">
    <div class="inner">
        <div class="ft_1">
            <ul class="link">
                <li>
                    <a href="">이용약관 & 환불정책</a></li>
                <li>
                    <a href="">개인정보취급방침</a></li>
            </ul>
            <div class="sns">
                <ul>
                    <li><a href="" target="_blank">인스타그램</a></li>
                    <li><a href="" target="_blank">유튜브</a></li>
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
                    Email. : help@eeuncomm.com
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



<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});


</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");