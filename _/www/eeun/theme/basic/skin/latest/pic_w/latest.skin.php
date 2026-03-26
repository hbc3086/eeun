<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$latest_skin_url.'/style.css">', 0);

?>

<script type="text/javascript">
function checkFrm(obj) {
   return true;
 

}
</script>
<div class="pic_li_lt">
    <p>수강문의</p>
  <form name=frm method=post action="<?=$g5['path']?>/eeun/bbs/write_update.php" onsubmit="return checkFrm(this);">
		<input type="hidden" name=bo_table value="<?=$bo_table?>">
		<input type="hidden" name="token" value=<?php echo get_write_token($bo_table) ?>>       
        <input type="hidden" name="w" value="">

	<div>이름     <input type="text" name="wr_name" itemname="이름">      </div>     
            
	<div>연락처   <input type="text" name="wr_subject" itemname="전화번호"></div>
            
	<div>이메일    <input type="text" name="wr_content" itemname="이메일">  </div>
<!--	         <textarea name="wr_content" id="" cols="30" rows="10" required itemname="문의내용"></textarea>
 	  <div class="write_div">
        <?php echo $captcha_html ?>
    </div> -->
<input class="button" name="image" type="submit" value="신청하기" alt="문의">
</form>
  

</div>
