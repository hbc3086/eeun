<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
    return;
}

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.
?>
       

    </div>
</div>
</div>

<footer id="footer">
    <div class="inner">
        <div class="ft_1">
            <ul class="link">
                <li>
                    <a href="">이용약관</a></li>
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



<script>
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
</script>

<?php
$sec = get_microtime() - $begin_time;
$file = $_SERVER['SCRIPT_NAME'];

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<script src="<?php echo G5_JS_URL; ?>/sns.js"></script>
<!-- } 하단 끝 -->

<?php
include_once(G5_THEME_PATH.'/tail.sub.php');