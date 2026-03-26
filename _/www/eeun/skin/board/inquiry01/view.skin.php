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
				<th scope="row"><span class="star">*</span><label for="wr_name">이름<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_name];?></td>
			</tr>
            <tr>
				<th scope="row"><span class="star">*</span><label for="wr_1">연락처</label></th>
				<td><?php echo $wr_1[0]; ?> - <?php echo $wr_1[1]; ?> - <?php echo $wr_1[2]; ?></td>
			</tr>
			<tr>
				<th scope="row"><label for="wr_6">이메일</label></th>
				<td><?php echo $wr_6[0]; ?>@<?php echo $wr_6[1]; ?></td>
				</td>
			 </tr>				
			</tbody>
		</table>

        <div id="formTitle" class="clearfix">
			<h2>관심 분야</h2>			
		</div>
		<table id="formTable">
			<tbody>
				<tr> 
					<th scope="row"><span class="star">*</span><label for="wr_4">다중 선택 가능<strong class="sound_only">필수</strong></label></th>
					 <td><?php echo $view['wr_4']; ?></td> 
				</tr>
			</tbody>
        </table>

        <div id="formTitle" class="clearfix">
			<h2>상담 목적</h2>			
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
			<h2>통화 가능한 시간대 (예: 평일 오후 / 주말 오전 등)</h2>
		</div>
        <table id="formTable">
			<tbody>
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_subject">입력란<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_subject]; ?></td>
			</tr>					
			</tbody>
		</table>

        <div id="formTitle" class="clearfix">
			<h2>현재 고민이나 바라는 점 (예: 입찰 프리젠테이션에서 바로 사용할 수 있는 스킬을 배우고 싶어요 / 신뢰감 있는 목소리와 말투를 만들고 싶어요)</h2>
		</div>
        <table id="formTable">
			<tbody>
			<tr>
				<th scope="row"><label for="wr_content">입력란<strong class="sound_only">필수</strong></label></th>
				<td><?php echo $view[wr_content]; ?></td>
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