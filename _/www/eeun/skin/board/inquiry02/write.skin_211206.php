<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);

$domain_array = Array("직접입력","naver.com", "hanmail.net", "nate.com", "hotmaiil.com", "paran.com", "yahoo.com", "chol.com", "dreamwiz.com", "empal.com", "freechal.com", "gmail.com", "hanafos.com", "hanmir.com", "hitel.net", "korea.com", "lycos.co.kr", "netian.com");

$wr_homepage   = explode("|",$write[wr_homepage]);
$wr_h_1  = $wr_homepage[0];  
$wr_h_2  = $wr_homepage[1];
$wr_h_3  = $wr_homepage[2];
$wr_h_4  = $wr_homepage[3];

$wr_1   = explode("|",$write[wr_1]);
$wr_1_1 = $wr_1[0];  
$wr_1_2 = $wr_1[1];
$wr_1_3 = $wr_1[2];
$wr_1_4 = $wr_1[3];
$wr_1_5 = $wr_1[4];

$wr_email   = explode("|",$write[wr_email]);
$wr_email_1 = $wr_email[0];  
$wr_email_2 = $wr_email[1];


//$wr_3   = explode("|",$write[wr_3]);
//$wr_3_1 = $wr_3[0];  
//$wr_3_2 = $wr_3[1];
//$wr_3_3 = $wr_3[2];
//$wr_3_4 = $wr_3[3];

//$wr_5   = explode("|",$write[wr_5]);
//$wr_5_1 = $wr_5[0];  
//$wr_5_2 = $wr_5[1];

$wr_6   = explode("|",$write[wr_6]);
$wr_6_1 = $wr_6[0];  
$wr_6_2 = $wr_6[1];



//$wr_10   = explode("|",$write[wr_10]);
//$wr_10_1 = $wr_10[0];  
//$wr_10_2 = $wr_10[1];
//$wr_10_3 = $wr_10[2];
//$wr_10_4 = $wr_10[3];
//$wr_10_5 = $wr_10[4];
//$wr_10_6 = $wr_10[5];
//$wr_10_7 = $wr_10[6];

?>

<section id="bo_w">
    <!--<h2 id="container_title"><?php echo $g5['title'] ?></h2>-->

    <!-- 게시물 작성/수정 시작 { -->
    <form name="fwrite" id="fwrite" action="<?php echo $action_url ?>" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off" style="width:<?php echo $width; ?>">
    <input type="hidden" name="uid" value="<?php echo get_uniqid(); ?>">
    <input type="hidden" name="w" value="<?php echo $w ?>">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="wr_id" value="<?php echo $wr_id ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
    <input type="hidden" name="wr_email" value="now7436@daum.net">

    <div class="tbl_frm01 tbl_wrap">
		 
		<div id="formTitle" class="clearfix">
			<h2><span><img src="../../ko/images/greeting/greet_icon.png" style="vertical-align: bottom;"></span> 회사정보</h2>		
		</div>
		<table id="formTable">
			<tbody>
		
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_2">회사명<strong class="sound_only">필수</strong></label></th>
				<td><input type="text" name="wr_2" value="<?php echo $wr_2 ?>" id="wr_2" required class="frm_input required" size="50" maxlength="50" placeholder=""></td>
			</tr>
			<tr>
				<th scope="row"><label for="wr_3">부서명</label></th>
				<td><input type="text" name="wr_3" value="<?php echo $wr_3 ?>" id="wr_3" class="frm_input" size="50" maxlength="50" placeholder=""></td>
			</tr>
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_name">담당자 성명<strong class="sound_only">필수</strong></label></th>
				<td><input type="text" name="wr_name" value="<?php echo $name ?>" id="wr_name" required class="frm_input required" size="50" maxlength="50" placeholder=""></td>
			</tr>
		    <tr>
				<th scope="row"><label for="wr_10">홈페이지</label></th>
				<td><input type="text" name="wr_10" value="<?php echo $wr_10 ?>" id="wr_10" class="frm_input" size="50" maxlength="50"></td>
			</tr>
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_6">이메일</label></th>
				<td>
					<input name="wr_6_1" type="text" id="email1" class="frm_input required" size="20" > @
					<input name="wr_6_2" type="text" id="email2" class="frm_input required" size="20" >
					<select name="email_select" id="email_select" onChange="checkemailaddy();" class="frm_input">
						<option value="1" selected>직접입력</option>
						<option value="gmail.com">gmail.com</option>
						<option value="daum.net">hanmail.net</option>
						<option value="hotmail.com">hotmail.com</option>
						<option value="nate.com">nate.com</option>
						<option value="naver.com">naver.com</option>
					</select>
				</td>
			 </tr>
			<script>
				//이메일 도메인
				function checkemailaddy() {
					if (document.fwrite.email_select.value == '1') {
						document.fwrite.wr_6_2.readOnly = false;
						document.fwrite.wr_6_2.value = '';
						document.fwrite.wr_6_2.focus();
					}
					else {
						document.fwrite.wr_6_2.readOnly = true;
						document.fwrite.wr_6_2.value = document.fwrite.email_select.value;
					}
				}
			</script>
			<tr>
				<th scope="row"><label for="wr_1_1">전화번호</label></th>
				<td>
					<input type="text" name="wr_1_1" id="wr_1_1"  size="14" maxlength="4" class="frm_input  "> -
					<input type="text" name="wr_1_2" id="wr_1_2"  size="13" maxlength="4" class="frm_input  "> -
					<input type="text" name="wr_1_3" id="wr_1_3"  size="13" maxlength="4" class="frm_input  ">			
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wr_homepage">팩스번호</label></th>
				<td>
					<input type="text" name="wr_h_1" id="wr_h_1"  size="14" maxlength="4" class="frm_input  "> -
					<input type="text" name="wr_h_2" id="wr_h_2"  size="13" maxlength="4" class="frm_input  "> -
					<input type="text" name="wr_h_3" id="wr_h_3"  size="13" maxlength="4" class="frm_input  ">			
				</td>
			</tr>			
			</tbody>
		</table>

	    <div id="formTitle" class="clearfix">
			<h2><span><img src="../../ko/images/greeting/greet_icon.png" style="vertical-align: bottom;"></span> 간략한 제목을 입력하세요</h2>
		</div>
        <table id="formTable">
			<tbody>
			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_subject">제목<strong class="sound_only">필수</strong></label></th>
				<td><input type="text" name="wr_subject" value="<?php echo $subject ?>" id="wr_subject" required class="frm_input required" size="167" maxlength="50" placeholder=""></td>
			</tr>					
			</tbody>
		</table>

		<div id="formTitle" class="clearfix">
			<h2><span><img src="../../ko/images/greeting/greet_icon.png" style="vertical-align: bottom;"></span> 문의하실 내용을 자세히 기재해 주세요</h2>			
		</div>
		<table id="formTable">
			<tbody>
				<tr> 
					<th scope="row"><span class="star">*</span><label for="wr_4">구분<strong class="sound_only">필수</strong></label></th>
					 <td> 						
						 <input type='radio' name='wr_4' value='구매상담' <? if($write[wr_4] == "구매상담") echo "checked";?>>구매상담&nbsp;&nbsp;
						 <input type='radio' name='wr_4' value='샘플검사' <? if($write[wr_4] == "샘플검사") echo "checked";?>>샘플검사&nbsp;&nbsp;
 						 <input type='radio' name='wr_4' value='분석의뢰' <? if($write[wr_4] == "분석의뢰") echo "checked";?>>분석의뢰&nbsp;&nbsp;
 						 <input type='radio' name='wr_4' value='기타' <? if($write[wr_4] == "기타") echo "checked";?>>기타
					 </td> 
				</tr>
				<tr> 
					<th scope="row"><span class="star">*</span><label for="wr_5">구분<strong class="sound_only">필수</strong></label></th>
					 <td> 						
						 <input type='radio' name='wr_5' value='식품,제약 이물검사(국내)' <? if($write[wr_5] == "식품,제약 이물검사(국내)") echo "checked";?>>식품,제약 이물검사(국내)&nbsp;&nbsp;
						 <input type='radio' name='wr_5' value='식품,제약 이물검사(해외)' <? if($write[wr_5] == "식품,제약 이물검사(해외)") echo "checked";?>>식품,제약 이물검사(해외)&nbsp;&nbsp;
 						 <input type='radio' name='wr_5' value='기계 및 부품관련' <? if($write[wr_5] == "기계 및 부품관련") echo "checked";?>>기계 및 부품관련
					 </td> 
				</tr>
			    <tr>
					<th scope="row"><span class="star">*</span><label for="wr_content">내용<strong class="sound_only">필수</strong></label></th>
					<td class="wr_content">
						<?php if($write_min || $write_max) { ?>
						<!-- 최소/최대 글자 수 사용 시 -->
						<p id="char_count_desc">이 게시판은 최소 <strong><?php echo $write_min; ?></strong>글자 이상, 최대 <strong><?php echo $write_max; ?></strong>글자 이하까지 글을 쓰실 수 있습니다.</p>
						<?php } ?>
						<?php echo $editor_html; // 에디터 사용시는 에디터로, 아니면 textarea 로 노출 ?>
						<?php if($write_min || $write_max) { ?>
						<!-- 최소/최대 글자 수 사용 시 -->
						<div id="char_count_wrap"><span id="char_count"></span>글자</div>
						<?php } ?>
					</td>
				</tr>					

			</tbody>
        </table>
    </div>

    <div class="btn_confirm">
        <input type="submit" value="접수신청" id="btn_submit" accesskey="s" class="btn_submit">
    </div>
    </form>
		<div id="layer"
		 style="display:none;position:fixed;overflow:hidden;z-index:1;-webkit-overflow-scrolling:touch;">
		<img src="//i1.daumcdn.net/localimg/localimages/07/postcode/320/close.png" id="btnCloseLayer"
			 style="cursor:pointer;position:absolute;right:-3px;top:-3px;z-index:1"
			 onclick="closeDaumPostcode()" alt="닫기 버튼">
		 </div>
	<script src="http://dmaps.daum.net/map_js_init/postcode.v2.js"></script>
	<script>
		// 우편번호 찾기 화면을 넣을 element
		var element_layer = document.getElementById('layer');

		function closeDaumPostcode() {
			// iframe을 넣은 element를 안보이게 한다.
			element_layer.style.display = 'none';
		}

		function execDaumPostcode() {
			new daum.Postcode({
				oncomplete: function (data) {
					// 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

					// 각 주소의 노출 규칙에 따라 주소를 조합한다.
					// 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
					var fullAddr = data.address; // 최종 주소 변수
					var extraAddr = ''; // 조합형 주소 변수

					// 기본 주소가 도로명 타입일때 조합한다.
					if (data.addressType === 'R') {
						//법정동명이 있을 경우 추가한다.
						if (data.bname !== '') {
							extraAddr += data.bname;
						}
						// 건물명이 있을 경우 추가한다.
						if (data.buildingName !== '') {
							extraAddr += (extraAddr !== '' ? ', ' + data.buildingName : data.buildingName);
						}
						// 조합형주소의 유무에 따라 양쪽에 괄호를 추가하여 최종 주소를 만든다.
						fullAddr += (extraAddr !== '' ? ' (' + extraAddr + ')' : '');
					}

					// 우편번호와 주소 정보를 해당 필드에 넣는다.
					document.getElementById('postcode').value = data.zonecode; //5자리 새우편번호 사용
					document.getElementById('address').value = fullAddr;
					document.getElementById('addressEnglish').value = data.addressEnglish;

					// iframe을 넣은 element를 안보이게 한다.
					// (autoClose:false 기능을 이용한다면, 아래 코드를 제거해야 화면에서 사라지지 않는다.)
					element_layer.style.display = 'none';
				},
				width: '100%',
				height: '100%'
			}).embed(element_layer);

			// iframe을 넣은 element를 보이게 한다.
			element_layer.style.display = 'block';

			// iframe을 넣은 element의 위치를 화면의 가운데로 이동시킨다.
			initLayerPosition();
		}

		// 브라우저의 크기 변경에 따라 레이어를 가운데로 이동시키고자 하실때에는
		// resize이벤트나, orientationchange이벤트를 이용하여 값이 변경될때마다 아래 함수를 실행 시켜 주시거나,
		// 직접 element_layer의 top,left값을 수정해 주시면 됩니다.
		function initLayerPosition() {
			var width = 550; //우편번호서비스가 들어갈 element의 width
			var height = 460; //우편번호서비스가 들어갈 element의 height
			var borderWidth = 5; //샘플에서 사용하는 border의 두께

			// 위에서 선언한 값들을 실제 element에 넣는다.
			element_layer.style.width = width + 'px';
			element_layer.style.height = height + 'px';
			element_layer.style.border = borderWidth + 'px solid';
			// 실행되는 순간의 화면 너비와 높이 값을 가져와서 중앙에 뜰 수 있도록 위치를 계산한다.
			element_layer.style.left = (((window.innerWidth || document.documentElement.clientWidth) - width) / 2 - borderWidth) + 'px';
			element_layer.style.top = (((window.innerHeight || document.documentElement.clientHeight) - height) / 2 - borderWidth) + 'px';
		}

function calculate_fee()
{
	var tv = "";
	var tm = "";
	var len = $('input:checkbox:checked').length;

	if(len) {
		for(var i=0; i<len; i++) {
			//alert($('input:checkbox:checked').eq(i).val());
			if (i != 0) {
				var tm = "<font color=red> / </font>";
			}
			tv += tm + $('input:checkbox:checked').eq(i).val();
			$('#service_fee').html(tv);
		}
	} else {
		$('#service_fee').html("");
	}
	
}	
    <?php if($write_min || $write_max) { ?>
    // 글자수 제한
    var char_min = parseInt(<?php echo $write_min; ?>); // 최소
    var char_max = parseInt(<?php echo $write_max; ?>); // 최대
    check_byte("wr_content", "char_count");

    $(function() {
        $("#wr_content").on("keyup", function() {
            check_byte("wr_content", "char_count");
        });
    });

    <?php } ?>
    function html_auto_br(obj)
    {
        if (obj.checked) {
            result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
            if (result)
                obj.value = "html2";
            else
                obj.value = "html1";
        }
        else
            obj.value = "";
    }

    function fwrite_submit(f)
    {
        <?php echo $editor_js; // 에디터 사용시 자바스크립트에서 내용을 폼필드로 넣어주며 내용이 입력되었는지 검사함   ?>

        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url+"/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function(data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('"+subject+"')가 포함되어있습니다");
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
            if (typeof(ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        if (document.getElementById("char_count")) {
            if (char_min > 0 || char_max > 0) {
                var cnt = parseInt(check_byte("wr_content", "char_count"));
                if (char_min > 0 && char_min > cnt) {
                    alert("내용은 "+char_min+"글자 이상 쓰셔야 합니다.");
                    return false;
                }
                else if (char_max > 0 && char_max < cnt) {
                    alert("내용은 "+char_max+"글자 이하로 쓰셔야 합니다.");
                    return false;
                }
            }
        }

       

        document.getElementById("btn_submit").disabled = "disabled";

        return true;
    }
    </script>
</section>
<!-- } 게시물 작성/수정 끝 -->