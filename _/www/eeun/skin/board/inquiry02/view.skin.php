<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);


$wr_homepage   = explode("|",$view[wr_homepage]);
$wr_h_1  = $wr_homepage[0];  
$wr_h_2  = $wr_homepage[1];
$wr_h_3  = $wr_homepage[2];
$wr_h_4  = $wr_homepage[3];

$wr_1   = explode("|",$view[wr_1]);
$wr_1_1 = $wr_1[0];  
$wr_1_2 = $wr_1[1];
$wr_1_3 = $wr_1[2];
$wr_1_4 = $wr_1[3];
$wr_1_5 = $wr_1[4];

$wr_2   = explode("|",$view[wr_2]);
$wr_2_1 = $wr_2[0];  
$wr_2_2 = $wr_2[1];
$wr_2_3 = $wr_2[2];
$wr_2_4 = $wr_2[3];
$wr_2_5 = $wr_2[4];




$wr_6   = explode("|",$view[wr_6]);
$wr_6_1 = $wr_6[0];  
$wr_6_2 = $wr_6[1];



?>

<script src="<?php echo G5_JS_URL; ?>/viewimageresize.js"></script>

<!-- 게시물 읽기 시작 { -->
<!-- div id="bo_v_table"><?php echo $board['bo_subject']; ?></div -->
  <div class="tbl_frm01 tbl_wrap">
		 
		<div id="formTitle" class="clearfix">
			<h2>기본정보</h2>		
		</div>
		<table id="formTable">
			<tbody>
		
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_subject">기관·기업명<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_subject];?></td>
			</tr>
            <tr>
				<th scope="row"><span class="star">*</span><label for="wr_content">부서명<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_content];?></td>
			</tr>
            <tr>
				<th scope="row"><span class="star">*</span><label for="wr_1">연락처 (유선전화)</label></th>
				<td><?php echo $wr_1[0]; ?> - <?php echo $wr_1[1]; ?> - <?php echo $wr_1[2]; ?></td>
			</tr>
            <tr>
				<th scope="row"><label for="wr_1">연락처 (Mobile)</label></th>
				<td><?php echo $wr_2[0]; ?> - <?php echo $wr_2[1]; ?> - <?php echo $wr_2[2]; ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="wr_6">이메일</label></th>
				<td><?php echo $wr_6[0]; ?>@<?php echo $wr_6[1]; ?></td>
				</td>
			 </tr>
             <tr>
				<th scope="row"><span class="star">*</span><label for="wr_name">담당자 이름<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_name];?></td>
			</tr>			
			</tbody>
		</table>


        <div id="formTitle" class="clearfix">
			<h2>희망 교육 유형</h2>			
		</div>
		<table id="formTable">
			<tbody>
				<tr> 
					<th scope="row"><label for="wr_7">구분<strong class="sound_only">필수</strong></label></th>
					<!-- <td><?php echo $view[wr_7]; ?></td>  -->
                    <td>
                    <?php 
                        if (strpos($view['wr_7'], '기타:') === 0) {
                            echo '기타 (' . str_replace('기타:', '', $view['wr_7']) . ')';
                        } else {
                            echo $view['wr_7'];
                        }
                    ?>
                    </td>
				</tr>
			</tbody>
        </table>

	    <div id="formTitle" class="clearfix">
			<h2>예상 인원 일정 (예: 팀장급 10명 / CS팀 15명)</h2>
		</div>
        <table id="formTable">
			<tbody>
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_3">입력란<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_3]; ?></td>
			</tr>					
			</tbody>
		</table>


        <div id="formTitle" class="clearfix">
			<h2>교육 희망 일정 (“희망 일정은 복수 선택 가능하며, 미확정 시에는 예상 시기를 기재해 주세요.”)</h2>
		</div>
        <table id="formTable">
            <div class="write_div" style="padding: 10px;"> 
            <?php echo $view[wr_8]; ?>
            <?php echo $view[wr_9]; ?>
            <?php echo $view[wr_10]; ?>
            </div> 
			<tbody>
			<tr>
				<th scope="row"><label for="wr_4">입력란<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_4]; ?></td>
			</tr>					
			</tbody>
		</table>






        <div id="formTitle" class="clearfix">
			<h2>요청사항 또는 참고 메모 (예: 2시간 워크숍 형태 / 부처 인증교육 연계 검토 중 등)</h2>
		</div>
        <table id="formTable">
			<tbody>
			<tr>
				<th scope="row"><label for="wr_5">입력란<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_5]; ?></td>
			</tr>					
			</tbody>
		</table>

    </div>
<article id="bo_v" style="width:<?php echo $width; ?>">
   




    <!-- 게시물 상단 버튼 시작 { -->
    <div id="bo_v_top" style="display:none">
        <?php
        ob_start();
         ?>
        <?php if ($prev_href || $next_href) { ?>
        <ul class="bo_v_nb">
            <?php if ($prev_href) { ?><li><a href="<?php echo $prev_href ?>" class="btn-default">이전글</a></li><?php } ?>
            <?php if ($next_href) { ?><li><a href="<?php echo $next_href ?>" class="btn-default">다음글</a></li><?php } ?>
        </ul>
        <?php } ?>

        <ul class="bo_v_com">
            <li><a href="<?php echo $list_href ?>" class="btn-default">목록</a></li>	
        </ul>
        <?php
        $link_buttons = ob_get_contents();
        ob_end_flush();
         ?>
    </div>
    <!-- } 게시물 상단 버튼 끝 -->

 

    <!-- 링크 버튼 시작 { -->
    <div id="bo_v_bot">
        <?php echo $link_buttons ?>
    </div>
    <!-- } 링크 버튼 끝 -->

</article>
<!-- } 게시판 읽기 끝 -->

<script>
<?php if ($board['bo_download_point'] < 0) { ?>
$(function() {
    $("a.view_file_download").click(function() {
        if(!g5_is_member) {
            alert("다운로드 권한이 없습니다.\n회원이시라면 로그인 후 이용해 보십시오.");
            return false;
        }

        var msg = "파일을 다운로드 하시면 포인트가 차감(<?php echo number_format($board['bo_download_point']) ?>점)됩니다.\n\n포인트는 게시물당 한번만 차감되며 다음에 다시 다운로드 하셔도 중복하여 차감하지 않습니다.\n\n그래도 다운로드 하시겠습니까?";

        if(confirm(msg)) {
            var href = $(this).attr("href")+"&js=on";
            $(this).attr("href", href);

            return true;
        } else {
            return false;
        }
    });
});
<?php } ?>

function board_move(href)
{
    window.open(href, "boardmove", "left=50, top=50, width=500, height=550, scrollbars=1");
}
</script>

<script>
$(function() {
    $("a.view_image").click(function() {
        window.open(this.href, "large_image", "location=yes,links=no,toolbar=no,top=10,left=10,width=10,height=10,resizable=yes,scrollbars=no,status=no");
        return false;
    });

    // 추천, 비추천
    $("#good_button, #nogood_button").click(function() {
        var $tx;
        if(this.id == "good_button")
            $tx = $("#bo_v_act_good");
        else
            $tx = $("#bo_v_act_nogood");

        excute_good(this.href, $(this), $tx);
        return false;
    });

    // 이미지 리사이즈
    $("#bo_v_atc").viewimageresize();
});

function excute_good(href, $el, $tx)
{
    $.post(
        href,
        { js: "on" },
        function(data) {
            if(data.error) {
                alert(data.error);
                return false;
            }

            if(data.count) {
                $el.find("strong").text(number_format(String(data.count)));
                if($tx.attr("id").search("nogood") > -1) {
                    $tx.text("이 글을 비추천하셨습니다.");
                    $tx.fadeIn(200).delay(2500).fadeOut(200);
                } else {
                    $tx.text("이 글을 추천하셨습니다.");
                    $tx.fadeIn(200).delay(2500).fadeOut(200);
                }
            }
        }, "json"
    );
}
</script>
<!-- } 게시글 읽기 끝 -->